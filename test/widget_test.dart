import 'package:flutter_test/flutter_test.dart';
import 'package:absensi_sekolah/main.dart';

void main() {
  testWidgets('App should render login screen', (WidgetTester tester) async {
    await tester.pumpWidget(const AbsensiApp());

    // Verifikasi halaman login tampil
    expect(find.text('Login Absensi Sekolah'), findsOneWidget);
    expect(find.text('Masuk'), findsOneWidget);
  });
}
