class Sale {
  final String id;
  final String brandName;
  final int discountPercentage;
  final DateTime endTime;
  final String imageUrl;
  final String description;

  Sale({
    required this.id,
    required this.brandName,
    required this.discountPercentage,
    required this.endTime,
    required this.imageUrl,
    this.description = '',
  });

  Duration get remainingTime {
    final now = DateTime.now();
    final difference = endTime.difference(now);
    return difference.isNegative ? Duration.zero : difference;
  }

  bool get isExpired => remainingTime == Duration.zero;
}
