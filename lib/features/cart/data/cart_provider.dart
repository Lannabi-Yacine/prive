import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/api_client.dart';
import '../domain/cart_item.dart';
import '../../product/domain/product_model.dart';
import 'cart_remote_data_source.dart';

class CartNotifier extends StateNotifier<List<CartItem>> {
  final CartRemoteDataSource _remoteDataSource;

  CartNotifier(this._remoteDataSource) : super([]) {
    _loadCart();
  }

  Future<void> _loadCart() async {
    try {
      final items = await _remoteDataSource.getCart();
      state = items;
    } catch (e) {
      print('Error loading cart: $e');
    }
  }

  Future<void> addProduct(Product product) async {
    try {
      await _remoteDataSource.addToCart(
        productId: product.id,
        quantity: 1,
      );

      final existingIndex = state.indexWhere(
        (item) => item.product.id == product.id,
      );

      if (existingIndex >= 0) {
        state = [
          for (int i = 0; i < state.length; i++)
            if (i == existingIndex)
              state[i].copyWith(quantity: state[i].quantity + 1)
            else
              state[i],
        ];
      } else {
        state = [...state, CartItem(product: product, quantity: 1)];
      }
    } catch (e) {
      print('Error adding to cart: $e');
      rethrow;
    }
  }

  Future<void> updateQuantity(String productId, int quantity) async {
    if (quantity <= 0) {
      await removeProduct(productId);
      return;
    }

    state = [
      for (final item in state)
        if (item.product.id == productId)
          item.copyWith(quantity: quantity)
        else
          item,
    ];
  }

  Future<void> removeProduct(String productId) async {
    state = state.where((item) => item.product.id != productId).toList();
  }

  Future<void> clearCart() async {
    try {
      await _remoteDataSource.clearCart();
      state = [];
    } catch (e) {
      print('Error clearing cart: $e');
      rethrow;
    }
  }

  int get itemCount => state.length;

  int get totalItems {
    return state.fold(0, (sum, item) => sum + item.quantity);
  }

  Future<void> refresh() async {
    await _loadCart();
  }
}

final apiClientProvider = Provider<ApiClient>((ref) {
  return ApiClient();
});

final cartRemoteDataSourceProvider = Provider<CartRemoteDataSource>((ref) {
  final apiClient = ref.watch(apiClientProvider);
  return CartRemoteDataSource(apiClient: apiClient);
});

final cartProvider = StateNotifierProvider<CartNotifier, List<CartItem>>((ref) {
  final remoteDataSource = ref.watch(cartRemoteDataSourceProvider);
  return CartNotifier(remoteDataSource);
});

final cartTotalProvider = Provider<double>((ref) {
  final cart = ref.watch(cartProvider);
  return cart.fold(0.0, (sum, item) => sum + item.totalPrice);
});

final cartSavingsProvider = Provider<double>((ref) {
  final cart = ref.watch(cartProvider);
  return cart.fold(0.0, (sum, item) => sum + item.totalSavings);
});

final cartItemCountProvider = Provider<int>((ref) {
  final cart = ref.watch(cartProvider);
  return cart.fold(0, (sum, item) => sum + item.quantity);
});
