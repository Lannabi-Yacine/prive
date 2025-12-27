import '../../../core/config/api_config.dart';
import '../../../core/network/api_client.dart';
import '../domain/sale_model.dart';

class CampaignRemoteDataSource {
  final ApiClient _apiClient;

  CampaignRemoteDataSource({required ApiClient apiClient})
      : _apiClient = apiClient;

  Future<List<Sale>> getCampaigns() async {
    try {
      final response = await _apiClient.get(ApiConfig.campaignsEndpoint);

      if (response.data['success'] == true) {
        final List campaigns = response.data['data']['campaigns'] ?? [];
        return campaigns.map((json) => _mapCampaignToSale(json)).toList();
      } else {
        throw Exception(response.data['message'] ?? 'Failed to load campaigns');
      }
    } catch (e) {
      print('Error fetching campaigns: $e');
      rethrow;
    }
  }

  Future<List<Sale>> getSpecialCampaigns() async {
    try {
      final response =
          await _apiClient.get(ApiConfig.specialCampaignsEndpoint);

      if (response.data['success'] == true) {
        final List campaigns = response.data['data']['campaigns'] ?? [];
        return campaigns.map((json) => _mapCampaignToSale(json)).toList();
      } else {
        throw Exception(response.data['message'] ?? 'Failed to load campaigns');
      }
    } catch (e) {
      print('Error fetching special campaigns: $e');
      rethrow;
    }
  }

  Sale _mapCampaignToSale(Map<String, dynamic> json) {
    return Sale(
      id: json['id'].toString(),
      brandName: json['title'] ?? '',
      discountPercentage: json['discount_percentage'] ?? 0,
      endTime: DateTime.parse(json['end_date']),
      imageUrl: json['banner_image'] ?? '',
      description: json['description'] ?? '',
    );
  }
}
