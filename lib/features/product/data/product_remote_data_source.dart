import '../../../core/config/api_config.dart';
import '../../../core/network/api_client.dart';
import '../domain/product_model.dart';

class ProductRemoteDataSource {
  final ApiClient _apiClient;

  ProductRemoteDataSource({required ApiClient apiClient})
      : _apiClient = apiClient;

  Future<List<Product>> getProducts({
    int? campaignId,
    int? brandId,
    String? search,
    int perPage = 20,
  }) async {
    try {
      final queryParams = <String, dynamic>{
        if (campaignId != null) 'campaign_id': campaignId,
        if (brandId != null) 'brand_id': brandId,
        if (search != null && search.isNotEmpty) 'search': search,
        'per_page': perPage,
      };

      final response = await _apiClient.get(
        ApiConfig.productsEndpoint,
        queryParameters: queryParams,
      );

      if (response.data['success'] == true) {
        final List products = response.data['data']['products'] ?? [];
        return products.map((json) => _mapJsonToProduct(json)).toList();
      } else {
        throw Exception(response.data['message'] ?? 'Failed to load products');
      }
    } catch (e) {
      print('Error fetching products: $e');
      rethrow;
    }
  }

  Future<Product> getProductById(String id) async {
    try {
      final response =
          await _apiClient.get('${ApiConfig.productDetailEndpoint}/$id');

      if (response.data['success'] == true) {
        final productJson = response.data['data']['product'];
        return _mapJsonToProduct(productJson);
      } else {
        throw Exception(response.data['message'] ?? 'Failed to load product');
      }
    } catch (e) {
      print('Error fetching product: $e');
      rethrow;
    }
  }

  Future<List<Product>> getFeaturedProducts() async {
    try {
      final response =
          await _apiClient.get(ApiConfig.featuredProductsEndpoint);

      if (response.data['success'] == true) {
        final List products = response.data['data']['products'] ?? [];
        return products.map((json) => _mapJsonToProduct(json)).toList();
      } else {
        throw Exception(response.data['message'] ?? 'Failed to load products');
      }
    } catch (e) {
      print('Error fetching featured products: $e');
      rethrow;
    }
  }

  Product _mapJsonToProduct(Map<String, dynamic> json) {
    final List<String> images = json['images'] != null
        ? List<String>.from(json['images'])
        : <String>[];

    final List variants = json['variants'] ?? [];
    final sizes = variants
        .where((v) => v['size'] != null)
        .map((v) => v['size'].toString())
        .toSet()
        .toList();

    final colors = variants
        .where((v) => v['color'] != null)
        .map((v) => v['color'].toString())
        .toSet()
        .toList();

    return Product(
      id: json['id'].toString(),
      name: json['name'] ?? '',
      originalPrice: double.tryParse(json['price_original'].toString()) ?? 0.0,
      discountedPrice:
          double.tryParse(json['price_discount'].toString()) ?? 0.0,
      imageUrl: images.isNotEmpty ? images.first : '',
      brand: json['brand']?['name'] ?? '',
      description: json['description'] ?? '',
      sizes: sizes,
      colors: colors,
    );
  }
}
