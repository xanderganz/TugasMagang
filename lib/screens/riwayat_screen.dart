import 'package:flutter/material.dart';
import '../services/api_service.dart';

class RiwayatScreen extends StatefulWidget {
  const RiwayatScreen({super.key});

  @override
  State<RiwayatScreen> createState() => _RiwayatScreenState();
}

class _RiwayatScreenState extends State<RiwayatScreen> {
  final _api = ApiService();
  late Future<List<dynamic>> _future;

  @override
  void initState() {
    super.initState();
    _future = _api.getRiwayatAbsensi();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Riwayat Absensi')),
      body: FutureBuilder<List<dynamic>>(
        future: _future,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            return Center(child: Text('Gagal muat riwayat: ${snapshot.error}'));
          }

          final riwayat = snapshot.data ?? [];

          if (riwayat.isEmpty) {
            return const Center(child: Text('Belum ada riwayat absensi.'));
          }

          return ListView.separated(
            padding: const EdgeInsets.all(16),
            itemCount: riwayat.length,
            separatorBuilder: (_, __) => const Divider(),
            itemBuilder: (context, i) {
              final r = riwayat[i];
              final telat = r['status'] == 'telat';

              return ListTile(
                leading: Icon(
                  telat ? Icons.warning_amber : Icons.check_circle,
                  color: telat ? Colors.orange : Colors.green,
                ),
                title: Text(r['waktu'] ?? '-'),
                subtitle: Text('Status: ${r['status'] ?? '-'}'),
              );
            },
          );
        },
      ),
    );
  }
}