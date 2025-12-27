import 'sale_model.dart';

abstract class SalesRepository {
  Future<List<Sale>> getSales();
}
