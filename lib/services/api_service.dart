import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:flutter/foundation.dart';

class ApiService {
  // Ganti sesuai alamat server Laravel.
  // Untuk HP Fisik (harus satu WiFi dengan laptop):
  static String get baseUrl {
    if (kIsWeb) return 'http://localhost:8000/api';
    // Gunakan IP WiFi laptop Anda agar bisa diakses dari HP fisik
    return 'http://10.156.44.105:8000/api';
  }

  final _storage = const FlutterSecureStorage();

  Future<String?> getToken() => _storage.read(key: 'token');

  Future<void> _saveToken(String token) => _storage.write(key: 'token', value: token);

  Future<void> _clearToken() => _storage.delete(key: 'token');

  // Login guru pakai email + password
  Future<Map<String, dynamic>> loginGuru(String email, String password) async {
    final res = await http.post(
      Uri.parse('$baseUrl/login/guru'),
      headers: {'Accept': 'application/json'},
      body: {'email': email, 'password': password},
    );

    final body = jsonDecode(res.body);

    if (res.statusCode != 200) {
      throw Exception(body['message'] ?? 'Login gagal');
    }

    await _saveToken(body['token']);
    return body['guru'];
  }

  // Login murid pakai NIS + password
  Future<Map<String, dynamic>> loginMurid(String nis, String password) async {
    final res = await http.post(
      Uri.parse('$baseUrl/login/murid'),
      headers: {'Accept': 'application/json'},
      body: {'nis': nis, 'password': password},
    );

    final body = jsonDecode(res.body);

    if (res.statusCode != 200) {
      throw Exception(body['message'] ?? 'Login gagal');
    }

    await _saveToken(body['token']);
    return body['murid'];
  }

  Future<void> logout() async {
    final token = await getToken();
    if (token == null) throw Exception('Sesi habis, silakan login ulang.');

    await http.post(
      Uri.parse('$baseUrl/logout'),
      headers: {'Authorization': 'Bearer $token', 'Accept': 'application/json'},
    );

    await _clearToken();
  }

  // Kirim foto + lokasi ke endpoint absensi
  Future<Map<String, dynamic>> submitAbsensi({
    required Uint8List fotoBytes,
    required String fotoName,
    required double lat,
    required double lon,
  }) async {
    final token = await getToken();
    if (token == null) throw Exception('Sesi habis, silakan login ulang.');

    final request = http.MultipartRequest('POST', Uri.parse('$baseUrl/absensi'))
      ..headers['Authorization'] = 'Bearer $token'
      ..headers['Accept'] = 'application/json'
      ..fields['lat'] = lat.toString()
      ..fields['lon'] = lon.toString()
      ..files.add(http.MultipartFile.fromBytes('foto', fotoBytes, filename: fotoName));

    final streamed = await request.send();
    final res = await http.Response.fromStream(streamed);
    final body = jsonDecode(res.body);

    if (res.statusCode != 200 && res.statusCode != 201) {
      throw Exception(body['message'] ?? 'Absensi gagal');
    }

    return body;
  }

  // Cek status absensi hari ini (apakah sudah masuk/pulang)
  Future<Map<String, dynamic>> cekStatusAbsensiHariIni() async {
    final token = await getToken();
    if (token == null) throw Exception('Sesi habis, silakan login ulang.');

    final res = await http.get(
      Uri.parse('$baseUrl/absensi/status-hari-ini'),
      headers: {'Authorization': 'Bearer $token', 'Accept': 'application/json'},
    );

    if (res.statusCode != 200) {
      throw Exception('Gagal mengecek status absensi hari ini');
    }

    return jsonDecode(res.body);
  }

  // Ambil jadwal (beda isi buat guru vs murid, backend yang nentuin)
  Future<List<dynamic>> getJadwal() async {
    final token = await getToken();
    if (token == null) throw Exception('Sesi habis, silakan login ulang.');

    final res = await http.get(
      Uri.parse('$baseUrl/jadwal'),
      headers: {'Authorization': 'Bearer $token', 'Accept': 'application/json'},
    );

    if (res.statusCode != 200) {
      throw Exception('Gagal ambil jadwal');
    }

    return jsonDecode(res.body);
  }

  // Ambil riwayat absensi pribadi
  Future<List<dynamic>> getRiwayatAbsensi() async {
    final token = await getToken();
    if (token == null) throw Exception('Sesi habis, silakan login ulang.');
    
    final res = await http.get(
      Uri.parse('$baseUrl/absensi/riwayat'),
      headers: {'Authorization': 'Bearer $token', 'Accept': 'application/json'},
    );

    if (res.statusCode != 200) {
      throw Exception('Gagal ambil riwayat absensi');
    }

    return jsonDecode(res.body);
  }
}