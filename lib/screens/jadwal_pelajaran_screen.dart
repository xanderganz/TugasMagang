import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'dashboard_screen.dart';
import 'presensi_screen.dart';
import 'riwayat_presensi_screen.dart';
import '../services/api_service.dart';
class JadwalPelajaranScreen extends StatefulWidget {
  const JadwalPelajaranScreen({super.key});

  @override
  State<JadwalPelajaranScreen> createState() => _JadwalPelajaranScreenState();
}

class _JadwalPelajaranScreenState extends State<JadwalPelajaranScreen> {
  final FlutterSecureStorage _storage = const FlutterSecureStorage();
  List<dynamic> allSchedules = [];
  bool isLoading = true;
  String selectedDay = _getCurrentDay();

  static String _getCurrentDay() {
    final int weekday = DateTime.now().weekday;
    switch (weekday) {
      case 1: return 'senin';
      case 2: return 'selasa';
      case 3: return 'rabu';
      case 4: return 'kamis';
      case 5: return 'jumat';
      default: return 'senin';
    }
  }

  @override
  void initState() {
    super.initState();
    _fetchJadwal();
  }

  Future<void> _fetchJadwal() async {
    final String baseUrl = ApiService.baseUrl;
    
    try {
      final token = await _storage.read(key: 'token');
      final response = await http.get(
        Uri.parse('$baseUrl/jadwal'),
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $token',
        },
      );

      if (response.statusCode == 200) {
        if (mounted) {
          setState(() {
            allSchedules = jsonDecode(response.body);
            isLoading = false;
          });
        }
      } else {
        if (mounted) setState(() => isLoading = false);
      }
    } catch (e) {
      if (mounted) setState(() => isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF5F7F9),
      appBar: AppBar(
        backgroundColor: const Color(0xFFFFFFFF),
        elevation: 0,
        surfaceTintColor: Colors.transparent,
        titleSpacing: 16,
        bottom: PreferredSize(
          preferredSize: const Size.fromHeight(1.0),
          child: Container(
            color: const Color(0xFFE4BEBA),
            height: 1.0,
          ),
        ),
        title: Row(
          children: [
            Image.asset(
              'assets/images/logo.png',
              width: 32,
              height: 32,
              fit: BoxFit.contain,
            ),
            const SizedBox(width: 8),
            const Text(
              'SMKTAG',
              style: TextStyle(
                fontFamily: 'Manrope',
                fontSize: 24,
                fontWeight: FontWeight.w700,
                color: Color(0xFFA20513), // primary
                letterSpacing: -0.5,
              ),
            ),
          ],
        ),
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 16.0),
            child: Container(
              width: 32,
              height: 32,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: const Color(0xFFC62828).withValues(alpha: 0.1),
              ),
              child: const Icon(Icons.person, size: 20, color: Color(0xFFC62828)),
            ),
          ),
        ],
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.symmetric(vertical: 16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Header Section
              const Padding(
                padding: EdgeInsets.symmetric(horizontal: 16.0),
                child: Text(
                  'Jadwal Kelas',
                  style: TextStyle(
                    fontFamily: 'Manrope',
                    fontSize: 28,
                    fontWeight: FontWeight.w600,
                    color: Color(0xFF271816), // on-surface
                  ),
                ),
              ),
              const SizedBox(height: 16),
              
              _buildDaySelector(),
              
              const SizedBox(height: 24),
              
              // Schedule List with Timeline
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 16.0),
                child: Stack(
                  children: [
                    // Vertical Timeline Line
                    Positioned(
                      left: 59, // ~60px for time column, then align center with dot
                      top: 16,
                      bottom: 16,
                      child: Container(
                        width: 2,
                        color: const Color(0xFFE0E4E8), // border
                      ),
                    ),
                    _buildScheduleList(),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          border: Border(
            top: BorderSide(color: Color(0xFFE4BEBA), width: 1.0),
          ),
        ),
        child: BottomNavigationBar(
          type: BottomNavigationBarType.fixed,
          backgroundColor: const Color(0xFFFFFFFF),
          selectedItemColor: const Color(0xFFFFE0DD),
          unselectedItemColor: const Color(0xFF5B403D), // on-surface-variant
          selectedLabelStyle: const TextStyle(
            fontFamily: 'JetBrains Mono',
            fontSize: 10,
            fontWeight: FontWeight.w600,
          ),
          unselectedLabelStyle: const TextStyle(
            fontFamily: 'JetBrains Mono',
            fontSize: 10,
            fontWeight: FontWeight.w600,
          ),
          currentIndex: 1, // Jadwal is active
          items: [
            const BottomNavigationBarItem(
              icon: Padding(
                padding: EdgeInsets.symmetric(vertical: 4),
                child: Icon(Icons.dashboard),
              ),
              label: 'Beranda',
            ),
            BottomNavigationBarItem(
              icon: Container(
                padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 4),
                decoration: BoxDecoration(
                  color: const Color(0xFFC62828), // primary-container
                  borderRadius: BorderRadius.circular(16),
                ),
                child: const Icon(Icons.calendar_today, color: Color(0xFFFFE0DD)),
              ),
              label: 'Jadwal',
            ),
            const BottomNavigationBarItem(
              icon: Padding(
                padding: EdgeInsets.symmetric(vertical: 4),
                child: Icon(Icons.camera_alt),
              ),
              label: 'Presensi',
            ),
            const BottomNavigationBarItem(
              icon: Padding(
                padding: EdgeInsets.symmetric(vertical: 4),
                child: Icon(Icons.history),
              ),
              label: 'Riwayat',
            ),
          ],
          onTap: (index) {
            switch (index) {
              case 0:
                Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const DashboardScreen()));
                break;
              case 2:
                Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const PresensiScreen()));
                break;
              case 3:
                Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const RiwayatPresensiScreen()));
                break;
            }
          },
        ),
      ),
    );
  }

  Widget _buildDaySelector() {
    final days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];
    final labels = ['SEN', 'SEL', 'RAB', 'KAM', 'JUM'];

    return SingleChildScrollView(
      scrollDirection: Axis.horizontal,
      padding: const EdgeInsets.symmetric(horizontal: 16.0),
      child: Row(
        children: List.generate(days.length, (index) {
          final day = days[index];
          final label = labels[index];
          final isActive = day == selectedDay;

          return Padding(
            padding: const EdgeInsets.only(right: 12.0),
            child: GestureDetector(
              onTap: () {
                setState(() {
                  selectedDay = day;
                });
              },
              child: Container(
                padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 20),
                decoration: BoxDecoration(
                  color: isActive ? const Color(0xFFC62828) : const Color(0xFFFFFFFF),
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(
                    color: isActive ? const Color(0xFFC62828) : const Color(0xFFE0E4E8),
                  ),
                  boxShadow: isActive
                      ? [
                          const BoxShadow(
                            color: Color(0x33C62828), // ring-primary-container/20
                            blurRadius: 0,
                            spreadRadius: 2,
                          )
                        ]
                      : null,
                ),
                child: Text(
                  label,
                  style: TextStyle(
                    fontFamily: 'JetBrains Mono',
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                    color: isActive ? const Color(0xFFFFFFFF) : const Color(0xFF5B403D), // on-surface-variant
                  ),
                ),
              ),
            ),
          );
        }),
      ),
    );
  }

  Widget _buildScheduleList() {
    if (isLoading) {
      return const Padding(
        padding: EdgeInsets.symmetric(vertical: 40.0),
        child: Center(
          child: CircularProgressIndicator(color: Color(0xFFC62828)),
        ),
      );
    }

    final daySchedules = allSchedules.where((s) => s['hari'] == selectedDay).toList();

    if (daySchedules.isEmpty) {
      return const Padding(
        padding: EdgeInsets.symmetric(vertical: 40.0),
        child: Center(
          child: Text(
            'Belum ada jadwal',
            style: TextStyle(
              fontFamily: 'Inter',
              fontSize: 14,
              color: Color(0xFF44474E),
            ),
          ),
        ),
      );
    }

    return Column(
      children: daySchedules.map((schedule) {
        final String startTime = schedule['jam_mulai']?.substring(0, 5) ?? '00:00';
        final String endTime = schedule['jam_selesai']?.substring(0, 5) ?? '00:00';
        final String title = schedule['mapel']?['nama'] ?? 'Mata Pelajaran';
        final String classInfo = schedule['kelas']?['nama'] ?? 'Kelas';
        final String guruName = schedule['guru']?['nama'] ?? ''; 
        
        final now = DateTime.now();
        final currentMinutes = now.hour * 60 + now.minute;
        final startParts = startTime.split(':');
        final endParts = endTime.split(':');
        final startMins = startParts.length == 2 ? (int.parse(startParts[0]) * 60 + int.parse(startParts[1])) : 0;
        final endMins = endParts.length == 2 ? (int.parse(endParts[0]) * 60 + int.parse(endParts[1])) : 0;
        
        final isToday = selectedDay == _JadwalPelajaranScreenState._getCurrentDay();
        final isActive = isToday && currentMinutes >= startMins && currentMinutes <= endMins;

        final isIstirahat = title.toLowerCase().contains('istirahat');

        Widget cardWidget;
        if (isIstirahat) {
          cardWidget = _buildBreakCard(
            startTime: startTime,
            endTime: endTime,
            title: title,
          );
        } else if (isActive) {
          cardWidget = _buildActiveClassCard(
            startTime: startTime,
            endTime: endTime,
            title: title,
            classInfo: classInfo,
            roomInfo: guruName,
          );
        } else {
          cardWidget = _buildClassCard(
            startTime: startTime,
            endTime: endTime,
            title: title,
            classInfo: classInfo,
            roomInfo: guruName,
            isActive: false,
          );
        }

        return Padding(
          padding: const EdgeInsets.only(bottom: 16.0),
          child: cardWidget,
        );
      }).toList(),
    );
  }

  Widget _buildClassCard({
    required String startTime,
    required String endTime,
    required String title,
    required String classInfo,
    required String roomInfo,
    required bool isActive,
  }) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        // Time Column
        Container(
          width: 50,
          margin: const EdgeInsets.only(top: 12),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Text(
                startTime,
                style: const TextStyle(
                  fontFamily: 'JetBrains Mono',
                  fontSize: 10,
                  fontWeight: FontWeight.w700,
                  color: Color(0xFF271816),
                ),
              ),
              const SizedBox(height: 4),
              Text(
                endTime,
                style: const TextStyle(
                  fontFamily: 'JetBrains Mono',
                  fontSize: 10,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF5B403D),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(width: 5),
        
        // Timeline Dot
        Container(
          margin: const EdgeInsets.only(top: 14),
          width: 10,
          height: 10,
          decoration: BoxDecoration(
            color: const Color(0xFFE0E4E8),
            shape: BoxShape.circle,
            border: Border.all(color: const Color(0xFFF5F7F9), width: 2), // ring-background
          ),
        ),
        const SizedBox(width: 12),
        
        // Card Content
        Expanded(
          child: Container(
            decoration: BoxDecoration(
              color: const Color(0xFFFFFFFF),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: const Color(0xFFE0E4E8)),
              boxShadow: const [
                BoxShadow(
                  color: Color(0x0D000000),
                  blurRadius: 2,
                  offset: Offset(0, 1),
                ),
              ],
            ),
            child: Stack(
              children: [
                Positioned(
                  left: 0,
                  top: 0,
                  bottom: 0,
                  child: Container(
                    width: 4,
                    decoration: const BoxDecoration(
                      color: Color(0xFFE0E4E8),
                      borderRadius: BorderRadius.only(
                        topLeft: Radius.circular(12),
                        bottomLeft: Radius.circular(12),
                      ),
                    ),
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Expanded(
                            child: Text(
                              title,
                              style: const TextStyle(
                                fontFamily: 'Manrope',
                                fontSize: 16,
                                fontWeight: FontWeight.w700,
                                color: Color(0xFF271816),
                                height: 1.2,
                              ),
                            ),
                          ),
                          const Icon(Icons.more_vert, size: 20, color: Color(0xFF5B403D)),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: const Color(0xFFFFE9E6), // surface-container
                              borderRadius: BorderRadius.circular(6),
                            ),
                            child: Row(
                              children: [
                                const Icon(Icons.group, size: 14, color: Color(0xFFA20513)), // primary
                                const SizedBox(width: 4),
                                Text(
                                  classInfo,
                                  style: const TextStyle(
                                    fontFamily: 'JetBrains Mono',
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: Color(0xFF271816),
                                  ),
                                ),
                              ],
                            ),
                          ),
                          const SizedBox(width: 8),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: const Color(0xFFFFF0EF), // surface-container-low
                              borderRadius: BorderRadius.circular(6),
                              border: Border.all(color: const Color(0xFFE0E4E8)),
                            ),
                            child: Row(
                              children: [
                                const Icon(Icons.meeting_room, size: 14, color: Color(0xFF5B403D)),
                                const SizedBox(width: 4),
                                Text(
                                  roomInfo,
                                  style: const TextStyle(
                                    fontFamily: 'JetBrains Mono',
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: Color(0xFF5B403D),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildActiveClassCard({
    required String startTime,
    required String endTime,
    required String title,
    required String classInfo,
    required String roomInfo,
  }) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          width: 50,
          margin: const EdgeInsets.only(top: 12),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Text(
                startTime,
                style: const TextStyle(
                  fontFamily: 'JetBrains Mono',
                  fontSize: 10,
                  fontWeight: FontWeight.w700,
                  color: Color(0xFFA20513), // primary
                ),
              ),
              const SizedBox(height: 4),
              Text(
                endTime,
                style: const TextStyle(
                  fontFamily: 'JetBrains Mono',
                  fontSize: 10,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF5B403D),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(width: 5),
        
        Container(
          margin: const EdgeInsets.only(top: 14),
          child: Stack(
            alignment: Alignment.center,
            children: [
              Container(
                width: 18,
                height: 18,
                decoration: BoxDecoration(
                  color: const Color(0xFFA20513).withValues(alpha: 0.2),
                  shape: BoxShape.circle,
                ),
              ),
              Container(
                width: 10,
                height: 10,
                decoration: BoxDecoration(
                  color: const Color(0xFFA20513),
                  shape: BoxShape.circle,
                  border: Border.all(color: const Color(0xFFF5F7F9), width: 2),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(width: 12),
        
        Expanded(
          child: Container(
            decoration: BoxDecoration(
              color: const Color(0xFFFFFFFF),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: const Color(0xFFA20513).withValues(alpha: 0.3)),
              boxShadow: const [
                BoxShadow(
                  color: Color(0x1AA20513), // ring-primary/10 (approximate box shadow for ring)
                  blurRadius: 4,
                  spreadRadius: 1,
                ),
              ],
            ),
            child: Stack(
              children: [
                Positioned(
                  left: 0,
                  top: 0,
                  bottom: 0,
                  child: Container(
                    width: 4,
                    decoration: const BoxDecoration(
                      color: Color(0xFFA20513),
                      borderRadius: BorderRadius.only(
                        topLeft: Radius.circular(12),
                        bottomLeft: Radius.circular(12),
                      ),
                    ),
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                                  margin: const EdgeInsets.only(bottom: 4),
                                  decoration: BoxDecoration(
                                    color: const Color(0xFFFFDAD6), // error-container
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: const Text(
                                    'Berlangsung',
                                    style: TextStyle(
                                      fontFamily: 'JetBrains Mono',
                                      fontSize: 10,
                                      fontWeight: FontWeight.w600,
                                      color: Color(0xFF93000A), // on-error-container
                                    ),
                                  ),
                                ),
                                Text(
                                  title,
                                  style: const TextStyle(
                                    fontFamily: 'Manrope',
                                    fontSize: 16,
                                    fontWeight: FontWeight.w700,
                                    color: Color(0xFF271816),
                                    height: 1.2,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          const Icon(Icons.more_vert, size: 20, color: Color(0xFF5B403D)),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: const Color(0xFFFFE9E6),
                              borderRadius: BorderRadius.circular(6),
                            ),
                            child: Row(
                              children: [
                                const Icon(Icons.group, size: 14, color: Color(0xFFA20513)),
                                const SizedBox(width: 4),
                                Text(
                                  classInfo,
                                  style: const TextStyle(
                                    fontFamily: 'JetBrains Mono',
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: Color(0xFF271816),
                                  ),
                                ),
                              ],
                            ),
                          ),
                          const SizedBox(width: 8),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: const Color(0xFFFFF0EF),
                              borderRadius: BorderRadius.circular(6),
                              border: Border.all(color: const Color(0xFFE0E4E8)),
                            ),
                            child: Row(
                              children: [
                                const Icon(Icons.meeting_room, size: 14, color: Color(0xFF5B403D)),
                                const SizedBox(width: 4),
                                Text(
                                  roomInfo,
                                  style: const TextStyle(
                                    fontFamily: 'JetBrains Mono',
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: Color(0xFF5B403D),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildBreakCard({
    required String startTime,
    required String endTime,
    required String title,
  }) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          width: 50,
          margin: const EdgeInsets.only(top: 8),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Text(
                startTime,
                style: const TextStyle(
                  fontFamily: 'JetBrains Mono',
                  fontSize: 10,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF5B403D),
                ),
              ),
              const SizedBox(height: 4),
              Text(
                endTime,
                style: const TextStyle(
                  fontFamily: 'JetBrains Mono',
                  fontSize: 10,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF5B403D),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(width: 5),
        
        Container(
          margin: const EdgeInsets.only(top: 10),
          width: 10,
          height: 10,
          decoration: BoxDecoration(
            color: const Color(0xFFEF6C00), // warning
            shape: BoxShape.circle,
            border: Border.all(color: const Color(0xFFF5F7F9), width: 2),
          ),
        ),
        const SizedBox(width: 12),
        
        Expanded(
          child: Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: const Color(0xFFFFF8F7), // surface-bright
              borderRadius: BorderRadius.circular(12),
              border: Border.all(
                color: const Color(0xFFEF6C00).withValues(alpha: 0.5), // warning dashed
                style: BorderStyle.solid, // Flutter doesn't support dashed border out of the box in simple Container
              ),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.local_cafe, size: 18, color: Color(0xFFEF6C00)),
                const SizedBox(width: 8),
                Text(
                  title.toUpperCase(),
                  style: const TextStyle(
                    fontFamily: 'JetBrains Mono',
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                    color: Color(0xFFEF6C00),
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }
}
