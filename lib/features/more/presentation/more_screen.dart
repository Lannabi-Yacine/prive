import 'package:flutter/material.dart';

class MoreScreen extends StatelessWidget {
  const MoreScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('More'),
      ),
      body: ListView(
        children: [
          _buildSection(
            context,
            title: 'Services',
            items: [
              _MenuItem(
                icon: Icons.card_giftcard,
                title: 'Gift Cards',
                subtitle: 'Buy and redeem gift cards',
                onTap: () {},
              ),
              _MenuItem(
                icon: Icons.local_offer,
                title: 'Coupons',
                subtitle: 'View available coupons',
                onTap: () {},
              ),
              _MenuItem(
                icon: Icons.redeem,
                title: 'Rewards Program',
                subtitle: 'Earn points on purchases',
                onTap: () {},
              ),
            ],
          ),
          _buildSection(
            context,
            title: 'Feedback',
            items: [
              _MenuItem(
                icon: Icons.star_outline,
                title: 'Rate Us',
                subtitle: 'Share your experience',
                onTap: () {
                  _showRatingDialog(context);
                },
              ),
              _MenuItem(
                icon: Icons.feedback_outlined,
                title: 'Send Feedback',
                subtitle: 'Help us improve',
                onTap: () {},
              ),
              _MenuItem(
                icon: Icons.bug_report_outlined,
                title: 'Report a Problem',
                subtitle: 'Let us know about issues',
                onTap: () {},
              ),
            ],
          ),
          _buildSection(
            context,
            title: 'Social',
            items: [
              _MenuItem(
                icon: Icons.share,
                title: 'Share App',
                subtitle: 'Invite your friends',
                onTap: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(
                      content: Text('Share functionality coming soon!'),
                    ),
                  );
                },
              ),
              _MenuItem(
                icon: Icons.group_outlined,
                title: 'Refer a Friend',
                subtitle: 'Get rewards for referrals',
                onTap: () {},
              ),
            ],
          ),
          _buildSection(
            context,
            title: 'Information',
            items: [
              _MenuItem(
                icon: Icons.info_outline,
                title: 'About Us',
                subtitle: 'Learn more about Privé',
                onTap: () {
                  showAboutDialog(
                    context: context,
                    applicationName: 'Privé by Fennacs',
                    applicationVersion: '1.0.0',
                    applicationLegalese: '© 2024 Fennacs. All rights reserved.',
                    children: [
                      const SizedBox(height: 16),
                      const Text(
                        'Privé by Fennacs is your exclusive destination for premium brands at unbeatable prices. We bring you limited-time sales on the brands you love.',
                      ),
                    ],
                  );
                },
              ),
              _MenuItem(
                icon: Icons.contact_support_outlined,
                title: 'Contact Us',
                subtitle: 'Get in touch with support',
                onTap: () {},
              ),
              _MenuItem(
                icon: Icons.work_outline,
                title: 'Careers',
                subtitle: 'Join our team',
                onTap: () {},
              ),
            ],
          ),
          const SizedBox(height: 16),
        ],
      ),
    );
  }

  Widget _buildSection(
    BuildContext context, {
    required String title,
    required List<_MenuItem> items,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(16, 16, 16, 8),
          child: Text(
            title,
            style: TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.bold,
              color: Colors.grey[600],
              letterSpacing: 0.5,
            ),
          ),
        ),
        ...items.map((item) => _buildMenuItem(context, item)),
        const Divider(height: 1),
      ],
    );
  }

  Widget _buildMenuItem(BuildContext context, _MenuItem item) {
    return ListTile(
      leading: Icon(item.icon),
      title: Text(item.title),
      subtitle: item.subtitle != null ? Text(item.subtitle!) : null,
      trailing: const Icon(Icons.chevron_right),
      onTap: item.onTap,
    );
  }

  void _showRatingDialog(BuildContext context) {
    int rating = 0;

    showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setState) {
          return AlertDialog(
            title: const Text('Rate Our App'),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Text('How would you rate your experience?'),
                const SizedBox(height: 16),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: List.generate(5, (index) {
                    return IconButton(
                      icon: Icon(
                        index < rating ? Icons.star : Icons.star_border,
                        color: Colors.amber,
                        size: 32,
                      ),
                      onPressed: () {
                        setState(() {
                          rating = index + 1;
                        });
                      },
                    );
                  }),
                ),
              ],
            ),
            actions: [
              TextButton(
                onPressed: () => Navigator.pop(context),
                child: const Text('Cancel'),
              ),
              TextButton(
                onPressed: rating > 0
                    ? () {
                        Navigator.pop(context);
                        ScaffoldMessenger.of(context).showSnackBar(
                          SnackBar(
                            content: Text('Thank you for rating us $rating stars!'),
                          ),
                        );
                      }
                    : null,
                child: const Text('Submit'),
              ),
            ],
          );
        },
      ),
    );
  }
}

class _MenuItem {
  final IconData icon;
  final String title;
  final String? subtitle;
  final VoidCallback onTap;

  _MenuItem({
    required this.icon,
    required this.title,
    this.subtitle,
    required this.onTap,
  });
}
