import 'campaign_remote_data_source.dart';
import '../domain/sale_model.dart';
import '../domain/sales_repository.dart';

class SalesRepositoryImpl implements SalesRepository {
  final CampaignRemoteDataSource _remoteDataSource;

  SalesRepositoryImpl({required CampaignRemoteDataSource remoteDataSource})
      : _remoteDataSource = remoteDataSource;

  @override
  Future<List<Sale>> getSales() async {
    try {
      return await _remoteDataSource.getCampaigns();
    } catch (e) {
      print('Error in getSales: $e');
      return [];
    }
  }

  Future<List<Sale>> getSpecialSales() async {
    try {
      return await _remoteDataSource.getSpecialCampaigns();
    } catch (e) {
      print('Error in getSpecialSales: $e');
      return [];
    }
  }
}
