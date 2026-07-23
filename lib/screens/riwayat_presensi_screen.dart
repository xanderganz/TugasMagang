import 'package:flutter/material.dart';
import 'dashboard_screen.dart';
import 'presensi_screen.dart';
import 'jadwal_pelajaran_screen.dart';
import '../services/api_service.dart';

class RiwayatPresensiScreen extends StatefulWidget {
  const RiwayatPresensiScreen({super.key});

  @override
  State<RiwayatPresensiScreen> createState() => _RiwayatPresensiScreenState();
}

class _RiwayatPresensiScreenState extends State<RiwayatPresensiScreen> {
  final ApiService _apiService = ApiService();
  bool _isLoading = true;
  List<dynamic> _riwayat = [];
  List<dynamic> _riwayatFiltered = [];
  String? _errorMessage;
  String _selectedFilter = 'Semua';

  @override
  void initState() {
    super.initState();
    _fetchRiwayat();
  }

  Future<void> _fetchRiwayat() async {
    try {
      final data = await _apiService.getRiwayatAbsensi();
      if (mounted) {
        setState(() {
          _riwayat = data;
          _riwayatFiltered = data;
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _errorMessage = e.toString();
          _isLoading = false;
        });
      }
    }
  }

  void _applyFilter(String filter) {
    setState(() {
      _selectedFilter = filter;
      if (filter == 'Semua') {
        _riwayatFiltered = _riwayat;
      } else if (filter == 'Bulan Ini') {
        final now = DateTime.now();
        _riwayatFiltered = _riwayat.where((item) {
          try {
            final date = DateTime.parse(item['waktu'].toString());
            return date.month == now.month && date.year == now.year;
          } catch (e) {
            return false;
          }
        }).toList();
      }
    });
  }

  String _formatBulanTahun(DateTime date) {
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return '${months[date.month - 1]} ${date.year}';
  }

  String _formatTanggal(String datetimeStr) {
    try {
      final date = DateTime.parse(datetimeStr);
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      return '${date.day.toString().padLeft(2, '0')} ${months[date.month - 1]} ${date.year}';
    } catch (e) {
      return datetimeStr.split(' ').first;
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
                color: Color(0xFFA20513),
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
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Header Section
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Riwayat',
                        style: TextStyle(
                          fontFamily: 'Manrope',
                          fontSize: 24,
                          fontWeight: FontWeight.w600,
                          color: Color(0xFF271816),
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        _formatBulanTahun(DateTime.now()),
                        style: const TextStyle(
                          fontFamily: 'Inter',
                          fontSize: 14,
                          color: Color(0xFF44474E),
                        ),
                      ),
                    ],
                  ),
                  PopupMenuButton<String>(
                    onSelected: _applyFilter,
                    itemBuilder: (context) => [
                      const PopupMenuItem(value: 'Semua', child: Text('Semua')),
                      const PopupMenuItem(value: 'Bulan Ini', child: Text('Bulan Ini')),
                    ],
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                      decoration: BoxDecoration(
                        color: const Color(0xFFFFFFFF),
                        borderRadius: BorderRadius.circular(8),
                        border: Border.all(color: const Color(0xFFE0E4E8)),
                      ),
                      child: Row(
                        children: [
                          const Icon(Icons.filter_list, size: 18, color: Color(0xFF271816)),
                          const SizedBox(width: 8),
                          Text(
                            _selectedFilter,
                            style: const TextStyle(
                              fontFamily: 'JetBrains Mono',
                              fontSize: 12,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF271816),
                              letterSpacing: 0.6,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 24),
              
              // History List
              if (_isLoading)
                const Padding(
                  padding: EdgeInsets.symmetric(vertical: 40.0),
                  child: Center(child: CircularProgressIndicator()),
                )
              else if (_errorMessage != null)
                Padding(
                  padding: const EdgeInsets.symmetric(vertical: 40.0),
                  child: Center(
                    child: Text(
                      'Error: $_errorMessage',
                      style: const TextStyle(color: Colors.red),
                    ),
                  ),
                )
              else if (_riwayatFiltered.isEmpty)
                const Padding(
                  padding: EdgeInsets.symmetric(vertical: 40.0),
                  child: Center(
                    child: Text(
                      'Belum ada data',
                      style: TextStyle(
                        fontFamily: 'Inter',
                        fontSize: 14,
                        color: Color(0xFF44474E),
                      ),
                    ),
                  ),
                )
              else
                ListView.separated(
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  itemCount: _riwayatFiltered.length,
                  separatorBuilder: (context, index) => const SizedBox(height: 16),
                  itemBuilder: (context, index) {
                    final item = _riwayatFiltered[index];
                    final waktuRaw = item['waktu'].toString();
                    final waktuParts = waktuRaw.split(' ');
                    final tgl = _formatTanggal(waktuRaw);
                    final jamMasuk = waktuParts.length > 1 ? waktuParts[1].substring(0, 5) : '-';
                    
                    final waktuPulangRaw = item['waktu_pulang']?.toString();
                    final waktuPulangParts = waktuPulangRaw != null ? waktuPulangRaw.split(' ') : [];
                    final jamPulang = waktuPulangParts.length > 1 ? waktuPulangParts[1].substring(0, 5) + ' WIB' : '-';
                    
                    final statusDB = item['status'].toString(); // "tepat" / "telat"
                    final isLate = statusDB == 'telat';
                    final statusLabel = 'Hadir';
                    final statusType = isLate ? 'Terlambat' : 'Tepat Waktu';

                    return _buildHistoryCard(
                      date: tgl,
                      status: statusLabel,
                      statusType: statusType,
                      timeIn: '$jamMasuk WIB',
                      timeOut: jamPulang,
                      isLate: isLate,
                    );
                  },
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
          unselectedItemColor: const Color(0xFF5B403D),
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
          currentIndex: 3, // Riwayat is active
          items: [
            const BottomNavigationBarItem(
              icon: Padding(
                padding: EdgeInsets.symmetric(vertical: 4),
                child: Icon(Icons.dashboard),
              ),
              label: 'Beranda',
            ),
            const BottomNavigationBarItem(
              icon: Padding(
                padding: EdgeInsets.symmetric(vertical: 4),
                child: Icon(Icons.calendar_today),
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
            BottomNavigationBarItem(
              icon: Container(
                padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 4),
                decoration: BoxDecoration(
                  color: const Color(0xFFC62828), // primary-container
                  borderRadius: BorderRadius.circular(16),
                ),
                child: const Icon(Icons.history, color: Color(0xFFFFE0DD)),
              ),
              label: 'Riwayat',
            ),
          ],
          onTap: (index) {
            switch (index) {
              case 0:
                Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const DashboardScreen()));
                break;
              case 1:
                Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const JadwalPelajaranScreen()));
                break;
              case 2:
                Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const PresensiScreen()));
                break;
            }
          },
        ),
      ),
    );
  }

  Widget _buildHistoryCard({
    required String date,
    required String status,
    required String statusType,
    required String timeIn,
    required String timeOut,
    required bool isLate,
  }) {
    final Color iconBgColor = isLate ? const Color(0xFFBA1A1A).withValues(alpha: 0.1) : const Color(0xFFFFF0EF);
    final Color iconColor = isLate ? const Color(0xFFBA1A1A) : const Color(0xFFA20513);
    final IconData iconData = isLate ? Icons.event_busy : Icons.event_available;
    final Color badgeColor = isLate ? const Color(0xFFBA1A1A) : const Color(0xFF2E7D32); // error : success

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFFFFFFFF),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: const Color(0xFFE0E4E8)),
        boxShadow: const [
          BoxShadow(
            color: Color(0x0D000000),
            blurRadius: 2,
            offset: Offset(0, 1),
          )
        ],
      ),
      child: Column(
        children: [
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Expanded(
                child: Row(
                  children: [
                    Container(
                      width: 40,
                      height: 40,
                      decoration: BoxDecoration(
                        color: iconBgColor,
                        shape: BoxShape.circle,
                      ),
                      child: Icon(iconData, color: iconColor, size: 20),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            date,
                            style: const TextStyle(
                              fontFamily: 'Inter',
                              fontSize: 16,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF271816),
                            ),
                            overflow: TextOverflow.ellipsis,
                          ),
                          const SizedBox(height: 2),
                          Text(
                            status,
                            style: const TextStyle(
                              fontFamily: 'Inter',
                              fontSize: 14,
                              color: Color(0xFF44474E),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(color: badgeColor),
                ),
                child: Row(
                  children: [
                    Container(
                      width: 6,
                      height: 6,
                      decoration: BoxDecoration(
                        color: badgeColor,
                        shape: BoxShape.circle,
                      ),
                    ),
                    const SizedBox(width: 4),
                    Text(
                      statusType,
                      style: TextStyle(
                        fontFamily: 'JetBrains Mono',
                        fontSize: 12,
                        fontWeight: FontWeight.w600,
                        color: badgeColor,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Container(
            height: 1,
            color: const Color(0xFFE0E4E8),
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'MASUK',
                      style: TextStyle(
                        fontFamily: 'JetBrains Mono',
                        fontSize: 12,
                        fontWeight: FontWeight.w600,
                        color: Color(0xFF44474E),
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      timeIn,
                      style: TextStyle(
                        fontFamily: 'Inter',
                        fontSize: 16,
                        fontWeight: isLate ? FontWeight.w500 : FontWeight.w400,
                        color: isLate ? const Color(0xFFBA1A1A) : const Color(0xFF271816),
                      ),
                    ),
                  ],
                ),
              ),
              Container(
                width: 1,
                height: 32,
                color: const Color(0xFFE0E4E8),
              ),
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.only(left: 16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'PULANG',
                        style: TextStyle(
                          fontFamily: 'JetBrains Mono',
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                          color: Color(0xFF44474E),
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        timeOut,
                        style: const TextStyle(
                          fontFamily: 'Inter',
                          fontSize: 16,
                          color: Color(0xFF271816),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
}
