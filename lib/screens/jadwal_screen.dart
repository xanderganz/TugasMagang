import 'package:flutter/material.dart';
import '../services/api_service.dart';

class JadwalScreen extends StatefulWidget {
  const JadwalScreen({super.key});

  @override
  State<JadwalScreen> createState() => _JadwalScreenState();
}

class _JadwalScreenState extends State<JadwalScreen> {
  final _api = ApiService();
  late Future<List<dynamic>> _future;

  @override
  void initState() {
    super.initState();
    _future = _api.getJadwal();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Jadwal')),
      body: FutureBuilder<List<dynamic>>(
        future: _future,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            return Center(child: Text('Gagal muat jadwal: ${snapshot.error}'));
          }

          final jadwal = snapshot.data ?? [];

          if (jadwal.isEmpty) {
            return const Center(child: Text('Belum ada jadwal.'));
          }

          return ListView.separated(
            padding: const EdgeInsets.all(16),
            itemCount: jadwal.length,
            separatorBuilder: (_, __) => const Divider(),
            itemBuilder: (context, i) {
              final j = jadwal[i];
              return ListTile(
                title: Text('${j['mapel']?['nama_mapel'] ?? '-'}'),
                subtitle: Text(
                  '${_ucapHari(j['hari'])} · ${j['jam_mulai']} - ${j['jam_selesai']}\n'
                  '${j['kelas'] != null ? 'Kelas: ${j['kelas']['nama_kelas']}' : 'Guru: ${j['guru']?['nama'] ?? '-'}'}',
                ),
                isThreeLine: true,
              );
            },
          );
        },
      ),
    );
  }

  String _ucapHari(String? hari) {
    if (hari == null || hari.isEmpty) return '-';
    return hari[0].toUpperCase() + hari.substring(1);
  }
}