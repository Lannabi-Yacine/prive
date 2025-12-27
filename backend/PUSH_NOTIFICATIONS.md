# Push Notifications Implementation Guide

## Overview

This document describes the complete Firebase Cloud Messaging (FCM) push notifications implementation for the PRIVÉ by FENNACS e-commerce platform.

---

## 📋 Features

✅ Device registration and management
✅ User notification preferences
✅ Order status notifications (Created, Shipped, Delivered, Cancelled)
✅ Campaign notifications (Started, Ending Soon)
✅ Scheduled notifications for campaigns
✅ Invalid token handling
✅ User opt-in/opt-out support

---

## 🗄️ Database Schema

### User Devices Table

Stores FCM tokens for user devices.

```sql
CREATE TABLE user_devices (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    fcm_token VARCHAR(255) UNIQUE NOT NULL,
    platform ENUM('android', 'ios') DEFAULT 'android',
    is_active BOOLEAN DEFAULT TRUE,
    last_used_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_user_active (user_id, is_active),
    INDEX idx_fcm_token (fcm_token)
);
```

### User Notification Preferences

Added columns to `users` table:

| Column | Type | Default | Description |
|--------|------|---------|-------------|
| `notifications_enabled` | boolean | true | Master switch for all notifications |
| `order_notifications` | boolean | true | Enable/disable order notifications |
| `campaign_notifications` | boolean | true | Enable/disable campaign notifications |
| `promotional_notifications` | boolean | true | Enable/disable promotional notifications |

---

## 🔧 Setup

### 1. Firebase Configuration

Ensure your Firebase service account JSON file is configured in `config/firebase.php`:

```php
return [
    'credentials' => env('FIREBASE_CREDENTIALS', storage_path('app/firebase-credentials.json')),
];
```

### 2. Environment Variables

Add to `.env`:

```env
FIREBASE_CREDENTIALS=/path/to/firebase-credentials.json
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Schedule Campaign Notifications

Add to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Check for campaigns starting or ending every hour
    $schedule->command('notifications:campaigns')->hourly();
}
```

---

## 📡 API Endpoints

### Device Registration

#### Register Device

Register a user's device to receive push notifications.

**Endpoint:** `POST /api/v1/devices/register`

**Request:**
```json
{
  "fcm_token": "eXaMpLe_FcM_ToKeN...",
  "platform": "android"
}
```

**Response:** `201 Created`
```json
{
  "success": true,
  "message": "Device registered successfully",
  "data": {
    "device": {
      "id": 1,
      "user_id": 1,
      "fcm_token": "eXaMpLe_FcM_ToKeN...",
      "platform": "android",
      "is_active": true,
      "last_used_at": "2024-01-20T10:00:00Z",
      "created_at": "2024-01-20T10:00:00Z"
    }
  }
}
```

**Notes:**
- If token already exists for another user, it will be reassigned
- If token exists for same user, it will be updated
- Prevents duplicate tokens

#### Unregister Device

Deactivate a device from receiving notifications.

**Endpoint:** `POST /api/v1/devices/unregister`

**Request:**
```json
{
  "fcm_token": "eXaMpLe_FcM_ToKeN..."
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Device unregistered successfully"
}
```

#### List User Devices

Get all devices registered to the authenticated user.

**Endpoint:** `GET /api/v1/devices`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "devices": [
      {
        "id": 1,
        "user_id": 1,
        "fcm_token": "eXaMpLe_FcM_ToKeN...",
        "platform": "android",
        "is_active": true,
        "last_used_at": "2024-01-20T10:00:00Z"
      }
    ]
  }
}
```

---

### Notification Preferences

#### Get Notification Preferences

**Endpoint:** `GET /api/v1/notifications/preferences`

**Response:** `200 OK`
```json
{
  "success": true,
  "data": {
    "preferences": {
      "notifications_enabled": true,
      "order_notifications": true,
      "campaign_notifications": true,
      "promotional_notifications": true
    }
  }
}
```

#### Update Notification Preferences

**Endpoint:** `PUT /api/v1/notifications/preferences`

**Request:**
```json
{
  "notifications_enabled": true,
  "order_notifications": true,
  "campaign_notifications": false,
  "promotional_notifications": true
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Notification preferences updated successfully",
  "data": {
    "preferences": {
      "notifications_enabled": true,
      "order_notifications": true,
      "campaign_notifications": false,
      "promotional_notifications": true
    }
  }
}
```

---

## 🔔 Notification Types

### 1. Order Notifications

Automatically sent when order status changes.

#### Order Confirmed
```
Title: "Commande confirmée"
Body: "Votre commande {order_number} a été confirmée avec succès."
Data: {
  "type": "order",
  "order_number": "ORD-ABC123",
  "status": "CONFIRMED"
}
```

#### Order Processing
```
Title: "Commande en cours"
Body: "Votre commande {order_number} est en cours de préparation."
```

#### Order Shipped
```
Title: "Commande expédiée"
Body: "Votre commande {order_number} a été expédiée. Vous la recevrez bientôt."
Data: {
  "type": "order",
  "order_number": "ORD-ABC123",
  "status": "SHIPPED"
}
```

#### Order Delivered
```
Title: "Commande livrée"
Body: "Votre commande {order_number} a été livrée avec succès. Merci pour votre achat!"
Data: {
  "type": "order",
  "order_number": "ORD-ABC123",
  "status": "DELIVERED"
}
```

#### Order Cancelled
```
Title: "Commande annulée"
Body: "Votre commande {order_number} a été annulée."
```

**Trigger Points:**
- ✅ Order created → Sends "Commande confirmée"
- ✅ Admin changes status to CONFIRMED
- ✅ Admin changes status to PROCESSING
- ✅ Admin changes status to SHIPPED
- ✅ Admin changes status to DELIVERED
- ✅ User cancels order

**Opt-out:** Users can disable via `order_notifications` preference

---

### 2. Campaign Notifications

#### Campaign Started
```
Title: "Nouvelle vente flash!"
Body: "{campaign_title} vient de commencer. Ne manquez pas cette occasion!"
Data: {
  "type": "campaign",
  "campaign_title": "Winter Sale 2024",
  "notification_type": "started"
}
```

#### Campaign Ending Soon
```
Title: "Dernière chance!"
Body: "{campaign_title} se termine dans 24 heures. Profitez-en maintenant!"
Data: {
  "type": "campaign",
  "campaign_title": "Winter Sale 2024",
  "notification_type": "ending_soon"
}
```

**Trigger Points:**
- ✅ Campaign starts (within 5 minutes of start time)
- ✅ Campaign ends in 24 hours

**Scheduling:**
- Runs via `php artisan notifications:campaigns`
- Should be scheduled hourly in production

**Opt-out:** Users can disable via `campaign_notifications` preference

---

## 🛠️ NotificationService Usage

### Sending Order Notifications

```php
use App\Services\NotificationService;

$notificationService = app(NotificationService::class);

// Send order notification
$notificationService->sendOrderNotification(
    $user,
    'ORD-ABC123',
    'SHIPPED'
);
```

### Sending Campaign Notifications

```php
// Campaign started
$notificationService->sendCampaignNotification(
    $user,
    'Winter Sale 2024',
    'started'
);

// Campaign ending soon
$notificationService->sendCampaignNotification(
    $user,
    'Winter Sale 2024',
    'ending_soon'
);
```

### Sending Custom Notifications

```php
// Send to specific user
$notificationService->sendToUser(
    $user,
    'Custom Title',
    'Custom message body',
    ['custom_key' => 'custom_value']
);

// Send to specific device
$notificationService->sendToDevice(
    $fcmToken,
    'Custom Title',
    'Custom message body',
    ['custom_key' => 'custom_value']
);

// Broadcast to all users
$results = $notificationService->broadcastToAllUsers(
    'Announcement',
    'Important message for all users',
    ['type' => 'announcement']
);
```

---

## 🔒 Security & Privacy

### User Consent

All notifications respect user preferences:

1. **Master Switch** - `notifications_enabled` must be true
2. **Category Switch** - Specific category must be enabled
3. **Active Account** - User account must be active

### Notification Flow

```
Check notifications_enabled = true
    ↓
Check category preference (order/campaign/promotional)
    ↓
Check user is_active = true
    ↓
Send notification to active devices
```

### Invalid Token Handling

When a notification fails due to invalid token:
- Device is automatically deactivated
- Prevents repeated failures
- User can re-register device

### Data Protection

- FCM tokens are stored securely
- Tokens are unique (no duplicates)
- Old tokens are deactivated automatically
- User can unregister devices anytime

---

## 📊 Scheduled Jobs

### Campaign Notification Command

**Command:** `php artisan notifications:campaigns`

**What it does:**
1. Checks for campaigns starting (within 5 min window)
2. Checks for campaigns ending in 24 hours
3. Dispatches notification jobs

**Schedule in production:**

```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->command('notifications:campaigns')->hourly();
}
```

### Job Classes

#### NotifyCampaignStarted

Sends notifications when a campaign starts.

```php
use App\Jobs\NotifyCampaignStarted;

NotifyCampaignStarted::dispatch($campaign);
```

#### NotifyCampaignEndingSoon

Sends notifications 24 hours before campaign ends.

```php
use App\Jobs\NotifyCampaignEndingSoon;

NotifyCampaignEndingSoon::dispatch($campaign);
```

---

## 🧪 Testing

### 1. Register Device

```bash
curl -X POST http://localhost:8000/api/v1/devices/register \
  -H "Authorization: Bearer YOUR_FIREBASE_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "fcm_token": "YOUR_FCM_TOKEN",
    "platform": "android"
  }'
```

### 2. Create Order (Triggers Notification)

```bash
curl -X POST http://localhost:8000/api/v1/orders \
  -H "Authorization: Bearer YOUR_FIREBASE_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "payment_method": "COD",
    "shipping_address": { ... }
  }'
```

### 3. Update Order Status (Triggers Notification)

```bash
curl -X PUT http://localhost:8000/api/v1/admin/orders/1/status \
  -H "Authorization: Bearer ADMIN_FIREBASE_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"status": "SHIPPED"}'
```

### 4. Test Campaign Notifications

```bash
# Run command manually
php artisan notifications:campaigns
```

### 5. Update Notification Preferences

```bash
curl -X PUT http://localhost:8000/api/v1/notifications/preferences \
  -H "Authorization: Bearer YOUR_FIREBASE_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "notifications_enabled": true,
    "order_notifications": true,
    "campaign_notifications": false
  }'
```

---

## 🐛 Troubleshooting

### Issue: Notifications not received

**Check:**
1. Device is registered: `GET /api/v1/devices`
2. Device is active: `is_active = true`
3. User preferences enabled
4. Firebase credentials configured correctly
5. FCM token is valid

### Issue: Invalid token errors

**Solution:**
- Device will be auto-deactivated
- User should re-register device
- Check Firebase console for token status

### Issue: Campaign notifications not sent

**Check:**
1. Scheduled command is running: `notifications:campaigns`
2. Campaign dates are correct
3. Campaign status is `ACTIVE`
4. Users have `campaign_notifications = true`

### Logs

All notification activities are logged:

```php
// Success
Log::info("Notification sent successfully to token: ...");

// Failure
Log::error("Failed to send notification to device {$device->id}: ...");

// Invalid token
Log::info("Deactivated device {$device->id} due to invalid token");
```

---

## 📱 Mobile App Integration

### 1. Get FCM Token

**Android (Flutter):**
```dart
import 'package:firebase_messaging/firebase_messaging.dart';

final FirebaseMessaging _messaging = FirebaseMessaging.instance;

Future<String?> getFCMToken() async {
  String? token = await _messaging.getToken();
  return token;
}
```

**iOS (Flutter):**
```dart
String? token = await _messaging.getAPNSToken();
```

### 2. Register Device

```dart
Future<void> registerDevice(String token) async {
  final response = await http.post(
    Uri.parse('$apiUrl/devices/register'),
    headers: {
      'Authorization': 'Bearer $firebaseIdToken',
      'Content-Type': 'application/json',
    },
    body: jsonEncode({
      'fcm_token': token,
      'platform': Platform.isAndroid ? 'android' : 'ios',
    }),
  );
}
```

### 3. Handle Incoming Notifications

```dart
FirebaseMessaging.onMessage.listen((RemoteMessage message) {
  print('Got a message whilst in the foreground!');
  print('Message data: ${message.data}');

  if (message.notification != null) {
    print('Message also contained a notification: ${message.notification}');

    // Handle notification based on type
    if (message.data['type'] == 'order') {
      // Navigate to order details
      Navigator.pushNamed(context, '/order-details',
        arguments: message.data['order_number']);
    } else if (message.data['type'] == 'campaign') {
      // Navigate to campaigns
      Navigator.pushNamed(context, '/campaigns');
    }
  }
});
```

### 4. Handle Background Notifications

```dart
FirebaseMessaging.onBackgroundMessage(_firebaseMessagingBackgroundHandler);

Future<void> _firebaseMessagingBackgroundHandler(RemoteMessage message) async {
  print("Handling a background message: ${message.messageId}");
}
```

### 5. Request Permission (iOS)

```dart
NotificationSettings settings = await _messaging.requestPermission(
  alert: true,
  announcement: false,
  badge: true,
  carPlay: false,
  criticalAlert: false,
  provisional: false,
  sound: true,
);
```

---

## 🎯 Best Practices

### 1. Token Management
- ✅ Register device on app launch
- ✅ Re-register when token refreshes
- ✅ Unregister on logout
- ✅ Handle token expiration gracefully

### 2. User Experience
- ✅ Ask permission before registering
- ✅ Provide clear opt-out options
- ✅ Show notification preferences in settings
- ✅ Don't spam users with notifications

### 3. Performance
- ✅ Use queues for mass notifications
- ✅ Batch notifications when possible
- ✅ Monitor FCM quota limits
- ✅ Handle failures gracefully

### 4. Testing
- ✅ Test on both Android and iOS
- ✅ Test foreground and background notifications
- ✅ Test with notifications disabled
- ✅ Test invalid token handling

---

## 📈 Monitoring

### Key Metrics to Track

1. **Registration Rate**
   - Devices registered vs. active users
   - Platform distribution (Android vs. iOS)

2. **Delivery Rate**
   - Successful sends vs. failures
   - Invalid token rate

3. **Engagement**
   - Notification open rate
   - Action taken rate

4. **Preferences**
   - Opt-out rate per category
   - Most disabled category

### Queries

**Active devices:**
```sql
SELECT COUNT(*) FROM user_devices WHERE is_active = true;
```

**Devices per user:**
```sql
SELECT user_id, COUNT(*) as device_count
FROM user_devices
WHERE is_active = true
GROUP BY user_id;
```

**Notification preferences:**
```sql
SELECT
  SUM(notifications_enabled) as enabled_count,
  SUM(order_notifications) as order_enabled,
  SUM(campaign_notifications) as campaign_enabled,
  SUM(promotional_notifications) as promo_enabled
FROM users
WHERE is_active = true;
```

---

## ✅ Summary

### What's Implemented

✅ **Device Management**
- Register/unregister devices
- Track multiple devices per user
- Auto-deactivate invalid tokens

✅ **Notification Preferences**
- Master enable/disable switch
- Category-specific preferences
- API to view/update preferences

✅ **Order Notifications**
- Confirmed, Processing, Shipped, Delivered, Cancelled
- Auto-triggered on status change
- French language messages

✅ **Campaign Notifications**
- Campaign started alerts
- 24-hour ending reminders
- Scheduled via cron job

✅ **Security**
- User consent required
- Preference checking
- Token validation
- Error handling

### Integration Points

- ✅ OrderService - Auto-sends on status change
- ✅ Scheduled Jobs - Campaign notifications
- ✅ API Endpoints - Device & preference management
- ✅ User Model - Preference helpers

### Ready for Production

The push notification system is **fully functional and production-ready** with:

- Complete FCM integration
- Robust error handling
- User privacy controls
- Comprehensive documentation
- Mobile app guidelines

---

**Status:** 🟢 **PRODUCTION READY**

**Version:** 1.0
**Implementation Date:** 2024
