import 'dart:typed_data';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:geolocator/geolocator.dart';
import '../services/api_service.dart';

class AbsensiScreen extends StatefulWidget {
  const AbsensiScreen({super.key});

  @override
  State<AbsensiScreen> createState() => _AbsensiScreenState();
}

class _AbsensiScreenState extends State<AbsensiScreen> {
  final _api = ApiService();
  XFile? _foto;
  Uint8List? _fotoBytes;
  bool _loading = false;
  
  bool _loadingStatus = true;
  bool _sudahMasuk = false;
  bool _sudahPulang = false;

  @override
  void initState() {
    super.initState();
    _fetchStatus();
  }

  Future<void> _fetchStatus() async {
    try {
      final status = await _api.cekStatusAbsensiHariIni();
      if (mounted) {
        setState(() {
          _sudahMasuk = status['sudah_masuk'] ?? false;
          _sudahPulang = status['sudah_pulang'] ?? false;
          _loadingStatus = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loadingStatus = false);
      }
    }
  }

  Future<void> _ambilFoto({ImageSource source = ImageSource.camera}) async {
    final picked = await ImagePicker().pickImage(source: source, imageQuality: 80);
    if (picked != null) {
      final bytes = await picked.readAsBytes();
      setState(() {
        _foto = picked;
        _fotoBytes = bytes;
      });
    }
  }

  Future<Position> _ambilLokasi() async {
    var permission = await Geolocator.checkPermission();

    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
    }

    if (permission == LocationPermission.deniedForever || permission == LocationPermission.denied) {
      throw Exception('Izin lokasi ditolak. Absensi butuh akses lokasi.');
    }

    if (!await Geolocator.isLocationServiceEnabled()) {
      throw Exception('GPS mati. Aktifkan lokasi dulu.');
    }

    return Geolocator.getCurrentPosition(desiredAccuracy: LocationAccuracy.high);
  }

  Future<void> _kirimAbsensi() async {
    if (_foto == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Ambil foto dulu.')),
      );
      return;
    }

    setState(() => _loading = true);

    try {
      final posisi = await _ambilLokasi();

      final hasil = await _api.submitAbsensi(
        fotoBytes: _fotoBytes!,
        fotoName: _foto!.name,
        lat: posisi.latitude,
        lon: posisi.longitude,
      );

      if (!mounted) return;

      final message = hasil['message'] ?? 'Absensi berhasil';
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(message)),
      );
      Navigator.pop(context, true); // Return true to signal refresh if needed
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
      );
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loadingStatus) {
      return Scaffold(
        appBar: AppBar(title: const Text('Absensi')),
        body: const Center(child: CircularProgressIndicator()),
      );
    }

    return Scaffold(
      appBar: AppBar(title: const Text('Absensi')),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            if (_fotoBytes != null)
              ClipRRect(
                borderRadius: BorderRadius.circular(8),
                child: Image.memory(_fotoBytes!, height: 260, fit: BoxFit.cover),
              )
            else
              Container(
                height: 260,
                decoration: BoxDecoration(
                  color: Colors.grey.shade200,
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Center(
                  child: Text(
                    _sudahPulang
                        ? 'Anda sudah absen masuk & pulang.'
                        : 'Belum ada foto',
                  ),
                ),
              ),
            const SizedBox(height: 16),
            if (!_sudahPulang)
              OutlinedButton.icon(
                icon: const Icon(Icons.camera_alt),
                label: const Text('Ambil Foto'),
                onPressed: _loading ? null : () => _ambilFoto(source: ImageSource.camera),
              ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              child: _sudahPulang
                  ? FilledButton.icon(
                      onPressed: null,
                      icon: const Icon(Icons.check_circle),
                      label: const Text('Absensi Selesai Hari Ini'),
                    )
                  : FilledButton(
                      onPressed: _loading ? null : _kirimAbsensi,
                      child: _loading
                          ? const CircularProgressIndicator()
                          : Text(_sudahMasuk ? 'Kirim Absensi Pulang' : 'Kirim Absensi Masuk'),
                    ),
            ),
          ],
        ),
      ),
    );
  }
}