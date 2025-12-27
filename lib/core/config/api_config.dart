class ApiConfig {
  static const String baseUrl = 'http://10.0.2.2:8000/api/v1';

  static const Duration connectTimeout = Duration(seconds: 30);
  static const Duration receiveTimeout = Duration(seconds: 30);

  static const Map<String, String> headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };

  static const String authEndpoint = '/auth/login';
  static const String profileEndpoint = '/auth/profile';

  static const String campaignsEndpoint = '/campaigns';
  static const String campaignDetailEndpoint = '/campaigns';
  static const String specialCampaignsEndpoint = '/campaigns/special';

  static const String productsEndpoint = '/products';
  static const String productDetailEndpoint = '/products';
  static const String featuredProductsEndpoint = '/products/featured';

  static const String cartEndpoint = '/cart';
  static const String addToCartEndpoint = '/cart/add';

  static const String ordersEndpoint = '/orders';
  static const String createOrderEndpoint = '/orders';
  static const String cancelOrderEndpoint = '/orders';
}
