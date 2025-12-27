import '../../../core/config/api_config.dart';
import '../../../core/network/api_client.dart';
import '../../product/domain/product_model.dart';
import '../domain/cart_item.dart';

class CartRemoteDataSource {
  final ApiClient _apiClient;

  CartRemoteDataSource({required ApiClient apiClient}) : _apiClient = apiClient;

  Future<List<CartItem>> getCart() async {
    try {
      final response = await _apiClient.get(ApiConfig.cartEndpoint);

      if (response.data['success'] == true) {
        final List cartItems = response.data['data']['cart_items'] ?? [];
        return cartItems.map((json) => _mapJsonToCartItem(json)).toList();
      } else {
        throw Exception(response.data['message'] ?? 'Failed to load cart');
      }
    } catch (e) {
      print('Error fetching cart: $e');
      rethrow;
    }
  }

  Future<void> addToCart({
    required String productId,
    String? variantId,
    int quantity = 1,
  }) async {
    try {
      final data = {
        'product_id': int.parse(productId),
        if (variantId != null) 'product_variant_id': int.parse(variantId),
        'quantity': quantity,
      };

      final response = await _apiClient.post(
        ApiConfig.addToCartEndpoint,
        data: data,
      );

      if (response.data['success'] != true) {
        throw Exception(
          response.data['message'] ?? 'Failed to add to cart',
        );
      }
    } catch (e) {
      print('Error adding to cart: $e');
      rethrow;
    }
  }

  Future<void> updateCartItem({
    required String cartItemId,
    required int quantity,
  }) async {
    try {
      final data = {'quantity': quantity};

      final response = await _apiClient.put(
        '${ApiConfig.cartEndpoint}/$cartItemId',
        data: data,
      );

      if (response.data['success'] != true) {
        throw Exception(
          response.data['message'] ?? 'Failed to update cart',
        );
      }
    } catch (e) {
      print('Error updating cart: $e');
      rethrow;
    }
  }

  Future<void> removeFromCart(String cartItemId) async {
    try {
      final response = await _apiClient.delete(
        '${ApiConfig.cartEndpoint}/$cartItemId',
      );

      if (response.data['success'] != true) {
        throw Exception(
          response.data['message'] ?? 'Failed to remove from cart',
        );
      }
    } catch (e) {
      print('Error removing from cart: $e');
      rethrow;
    }
  }

  Future<void> clearCart() async {
    try {
      final response = await _apiClient.delete(ApiConfig.cartEndpoint);

      if (response.data['success'] != true) {
        throw Exception(
          response.data['message'] ?? 'Failed to clear cart',
        );
      }
    } catch (e) {
      print('Error clearing cart: $e');
      rethrow;
    }
  }

  CartItem _mapJsonToCartItem(Map<String, dynamic> json) {
    final productJson = json['product'];
    final variantJson = json['variant'];

    final List<String> images = productJson['images'] != null
        ? List<String>.from(productJson['images'])
        : <String>[];

    final product = Product(
      id: productJson['id'].toString(),
      name: productJson['name'] ?? '',
      originalPrice:
          double.tryParse(productJson['price_original'].toString()) ?? 0.0,
      discountedPrice:
          double.tryParse(productJson['price_discount'].toString()) ?? 0.0,
      imageUrl: images.isNotEmpty ? images.first : '',
      brand: productJson['brand']?['name'] ?? '',
      description: productJson['description'] ?? '',
      sizes: variantJson != null && variantJson['size'] != null
          ? [variantJson['size']]
          : [],
      colors: variantJson != null && variantJson['color'] != null
          ? [variantJson['color']]
          : [],
    );

    return CartItem(
      product: product,
      quantity: json['quantity'] ?? 1,
    );
  }
}
