import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/api_client.dart';
import '../domain/sale_model.dart';
import '../domain/sales_repository.dart';
import 'campaign_remote_data_source.dart';
import 'sales_repository_impl.dart';

final apiClientProvider = Provider<ApiClient>((ref) {
  return ApiClient();
});

final campaignRemoteDataSourceProvider =
    Provider<CampaignRemoteDataSource>((ref) {
  final apiClient = ref.watch(apiClientProvider);
  return CampaignRemoteDataSource(apiClient: apiClient);
});

final salesRepositoryProvider = Provider<SalesRepository>((ref) {
  final remoteDataSource = ref.watch(campaignRemoteDataSourceProvider);
  return SalesRepositoryImpl(remoteDataSource: remoteDataSource);
});

final salesProvider = FutureProvider<List<Sale>>((ref) async {
  final repository = ref.watch(salesRepositoryProvider);
  return repository.getSales();
});
