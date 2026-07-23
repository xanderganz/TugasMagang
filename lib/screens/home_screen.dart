import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'login_screen.dart';
import 'absensi_screen.dart';
import 'jadwal_screen.dart';
import 'riwayat_screen.dart';

class HomeScreen extends StatelessWidget {
  final String tipe;
  final Map<String, dynamic> user;

  const HomeScreen({super.key, required this.tipe, required this.user});

  @override
  Widget build(BuildContext context) {
    final api = ApiService();

    return Scaffold(
      appBar: AppBar(
        title: const Text('Beranda'),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: () async {
              await api.logout();
              if (!context.mounted) return;
              Navigator.pushReplacement(
                context,
                MaterialPageRoute(builder: (_) => const LoginScreen()),
              );
            },
          ),
        ],
      ),
      body: Center(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text('Halo, ${user['nama']}', style: const TextStyle(fontSize: 18)),
            const SizedBox(height: 8),
            Text(tipe == 'guru' ? 'Login sebagai Guru' : 'Login sebagai Murid'),
            const SizedBox(height: 24),
            FilledButton.icon(
              icon: const Icon(Icons.camera_alt),
              label: const Text('Absen Sekarang'),
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const AbsensiScreen()),
                );
              },
            ),
            const SizedBox(height: 12),
            OutlinedButton.icon(
              icon: const Icon(Icons.schedule),
              label: const Text('Lihat Jadwal'),
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const JadwalScreen()),
                );
              },
            ),
            const SizedBox(height: 12),
            OutlinedButton.icon(
              icon: const Icon(Icons.history),
              label: const Text('Riwayat Absensi'),
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const RiwayatScreen()),
                );
              },
            ),
          ],
        ),
      ),
    );
  }
}