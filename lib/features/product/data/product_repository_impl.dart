import 'product_remote_data_source.dart';
import '../domain/product_model.dart';
import '../domain/product_repository.dart';

class ProductRepositoryImpl implements ProductRepository {
  final ProductRemoteDataSource _remoteDataSource;

  ProductRepositoryImpl({required ProductRemoteDataSource remoteDataSource})
      : _remoteDataSource = remoteDataSource;

  @override
  Future<Product> getProduct(String id) async {
    try {
      final product = await _remoteDataSource.getProductById(id);
      return product;
    } catch (e) {
      print('Error in getProduct: $e');
      rethrow;
    }
  }

  @override
  Future<List<Product>> getProducts() async {
    try {
      return await _remoteDataSource.getProducts();
    } catch (e) {
      print('Error in getProducts: $e');
      return [];
    }
  }

  Future<List<Product>> getProductsByCampaign(String campaignId) async {
    try {
      return await _remoteDataSource.getProducts(
        campaignId: int.tryParse(campaignId),
      );
    } catch (e) {
      print('Error in getProductsByCampaign: $e');
      return [];
    }
  }

  Future<List<Product>> getFeaturedProducts() async {
    try {
      return await _remoteDataSource.getFeaturedProducts();
    } catch (e) {
      print('Error in getFeaturedProducts: $e');
      return [];
    }
  }

  Future<List<Product>> searchProducts(String query) async {
    try {
      return await _remoteDataSource.getProducts(search: query);
    } catch (e) {
      print('Error in searchProducts: $e');
      return [];
    }
  }
}
