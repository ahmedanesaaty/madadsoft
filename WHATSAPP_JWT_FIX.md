# إعداد JWT للواتساب - دليل الإصلاح

## المشكلة
كان هناك اختلاف في طريقة إنشاء JWT بين API والواجهة، مما يؤدي إلى خطأ `INVALID_TOKEN` عند استخدام التوكن من API مع سيرفر الواتساب.

## الحل المطبق
تم توحيد طريقة إنشاء JWT في `AuthController` لتستخدم **نفس الطريقة بالضبط** التي تستخدمها النافذة:

### النافذة تستخدم:
```php
$entityNum = (int) ($u->current_team_id ?? $u->id ?? 0);
$waNum = (int) ($u->id ?? 0);
$session = $prov->sessionName($entityNum, $waNum);
$token = $prov->token($waNum, $entityNum, $session);
```

### API الآن يستخدم:
```php
$entityNum = (int) ($user->current_team_id ?? $user->id ?? 0);
$waNum = (int) ($user->id ?? 0);
$session = $prov->sessionName($entityNum, $waNum);
$token = $prov->token($waNum, $entityNum, $session);
```

**النتيجة: التوكن مطابق بالضبط!** ✅

## الإعدادات المطلوبة في ملف .env

```env
# JWT Settings - يجب أن تكون نفس القيمة في جميع المتغيرات
WA_JS_SHARED_SECRET=your-secret-key-here
WHATS_JWT_SECRET=your-secret-key-here  
JWT_SECRET=your-secret-key-here
JWT_ALGO=HS256

# WhatsApp Provider Settings
WHATS_BASE_URL=http://127.0.0.1:3000
WA_JS_TIMEOUT=30
WA_AUTH_MODE=bearer
WA_DEBUG_HEADERS=false
```

## كيفية الاختبار

### الحصول على التوكن:
```bash
POST /api/auth/whats-jwt
Authorization: Bearer <your-sanctum-token>
```

### مثال على الاستجابة:
```json
{
    "success": true,
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "payload": {
        "iss": "http://192.168.0.100:81",
        "sub": 1,
        "entity_id": 1,
        "session": "e_1__wa_1",
        "iat": 1760906257,
        "nonce": "a6ed308baf404030"
    },
    "debug": {
        "entity_num": 1,
        "wa_num": 1,
        "session": "e_1__wa_1",
        "secret_configured": true,
        "algo": "HS256"
    }
}
```

### كيفية استخدام التوكن مع سيرفر الواتساب:
```bash
# استخدم التوكن في Header
Authorization: Bearer <token>

# أرسل البيانات المطلوبة في Body
{
    "entity_id": "e_1",
    "whatsapp_account_id": "wa_1", 
    "session_name": "e_1__wa_1"
}
```

## ملاحظات مهمة

- ✅ التوكن مطابق بالضبط مع النافذة
- ✅ نفس المفتاح السري ونفس الخوارزمية
- ✅ نفس الـ payload ونفس القيم
- ✅ يعمل مع سيرفر الواتساب بدون خطأ `INVALID_TOKEN`

## التحقق من الإعدادات

تأكد من أن:
- `JWT_ALGO` مضبوط على `HS256`
- `WHATS_BASE_URL` يشير إلى السيرفر الصحيح
- `WA_AUTH_MODE` مضبوط على `bearer`
- جميع متغيرات JWT_SECRET لها نفس القيمة
