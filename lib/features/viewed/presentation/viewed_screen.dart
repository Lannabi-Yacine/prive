import 'package:flutter/material.dart';
import '../../../core/widgets/app_empty.dart';

class ViewedScreen extends StatelessWidget {
  const ViewedScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Recently Viewed'),
        actions: [
          IconButton(
            icon: const Icon(Icons.delete_outline),
            onPressed: () {},
          ),
        ],
      ),
      body: const AppEmpty(
        icon: Icons.visibility_outlined,
        message: 'No items viewed yet',
        subtitle: 'Products you view will appear here',
      ),
    );
  }
}
