# حالة الـFramework

هذا الملف يوثق نواة الـframework الموجودة في المشروع وما ينقصها. تطبيق Todo الموجود حاليًا مثال للتجربة فقط؛ تطوير نظام الحجز خارج نطاق هذا التوثيق.

## الموجود حاليًا

- نقطة دخول HTTP في `public/index.php` وتحميل الإعدادات والمسارات.
- `Request` لقراءة method وpath وquery parameters وJSON body وheaders.
- `Response` لبناء ردود JSON وتحديد status والـheaders ثم إرسالها.
- `Router` لمسارات GET وPOST وPUT وPATCH وDELETE، والمسارات الثابتة والديناميكية، بما فيها route parameters مثل `/users/{id}` وتمرير قيمها للـhandler.
- تمرير الطلب إلى controller أو callable، مع دعم middleware لكل route.
- `Pipeline` لتنفيذ middleware بالترتيب قبل الوصول إلى handler.
- `Container` لإنشاء الكلاسات وحل dependencies، بما فيها interfaces المعرفة في bindings، وقراءة قيم constructor الأساسية من bindings باسم parameter، واستخدام القيم الافتراضية عند توفرها.
- `ExceptionHandler` و`HttpException` لإرجاع أخطاء HTTP والتعامل مع الاستثناءات.
- عقود `RequestInterface` و`ResponseInterface` و`PipelineInterface` و`MiddlewareInterface`.

## ما ينقص نواة الـFramework

### أولوية قريبة

- إضافة اختبارات آلية للـContainer والراوتر والـmiddleware والـRequest/Response ومعالجة الأخطاء.
- تحسين الـContainer: معالجة الأنواع المركبة مثل union types برسالة واضحة، والتحقق من توافق قيمة binding مع النوع المطلوب.
- تحسين الـRouter: إرجاع أنواع واضحة، تمرير route parameters بأسمائها بدل القيم المرقمة، وضبط regex للمسارات الديناميكية.
- تحسين أخطاء الطلبات: تحويل JSON غير الصالح إلى رد 400 مناسب، والتعامل مع غياب قيم `$_SERVER` في سياقات الاختبار.
- منع تسريب stack trace ومسارات الملفات في ردود production؛ التفاصيل الحالية في `ExceptionHandler` ينبغي أن تقتصر على بيئة التطوير.

### لاحقًا حسب احتياج الـFramework

- إعدادات بيئات development/production وقراءة آمنة للإعدادات من environment variables.
- دعم middleware عامة أو مجموعات routes، مع توثيق ترتيب التنفيذ.
- تسجيل routes بطريقة أوضح، وإضافة HEAD وOPTIONS أو توثيق الطرق المدعومة.
- تحسين التحقق من handler وmiddleware وإرجاع أخطاء استخدام مفهومة.
- توثيق الاستخدام وأمثلة صغيرة، وإضافة أدوات جودة الكود مثل formatter وstatic analysis.

## ملاحظة عن bindings

الـContainer الحالي يبحث عن قيمة constructor الأساسية باستخدام اسم parameter. مثلًا `string $host` يبحث عن المفتاح `host` في `config/bindings.php`. القيم الموجودة هناك تخص إعدادات التطبيق التجريبي، وليست ميزة مرتبطة بنظام الحجز.
