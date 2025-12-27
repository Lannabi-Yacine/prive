import 'product_model.dart';

abstract class ProductRepository {
  Future<Product> getProduct(String id);
  Future<List<Product>> getProducts();
}
