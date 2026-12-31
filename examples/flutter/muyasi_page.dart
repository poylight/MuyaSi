import 'package:flutter/material.dart';
import 'package:webview_flutter/webview_flutter.dart';

class MuyaSiPage extends StatefulWidget {
  const MuyaSiPage({super.key});
  @override
  State<MuyaSiPage> createState() => _MuyaSiPageState();
}

class _MuyaSiPageState extends State<MuyaSiPage> {
  final web = WebViewController()
    ..setJavaScriptMode(JavaScriptMode.unrestricted)
    ..loadRequest(Uri.parse('https://chat.muyalink.com/chat.php?key=msi_YOUR_KEY'));

  @override
  Widget build(BuildContext context) =>
      Scaffold(body: SafeArea(child: WebViewWidget(controller: web)));
}
