abstract class AuthRepository {
  Future<void> login(String email, String password);
  Future<void> register(String email, String password);
  Future<void> loginWithGoogle();
  Future<void> logout();
  Future<void> sendPasswordReset(String email);
  String? getCurrentUserEmail();
  bool isAuthenticated();
}
