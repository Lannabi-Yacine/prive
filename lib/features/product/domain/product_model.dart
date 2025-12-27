class Product {
  final String id;
  final String name;
  final double originalPrice;
  final double discountedPrice;
  final String imageUrl;
  final String brand;
  final String description;
  final List<String> sizes;
  final List<String> colors;

  Product({
    required this.id,
    required this.name,
    required this.originalPrice,
    required this.discountedPrice,
    required this.imageUrl,
    required this.brand,
    this.description = '',
    this.sizes = const [],
    this.colors = const [],
  });

  double get discountPercentage {
    return ((originalPrice - discountedPrice) / originalPrice * 100);
  }

  double get savings => originalPrice - discountedPrice;
}
