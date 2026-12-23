# Workshop 6: Responsive Tailwind Styling

## Summary

Tailwind CSS v4 is loaded through Vite. The shared layout now provides the responsive page frame, navigation, success alert, and footer. Course, student, and authentication views use consistent form fields, buttons, cards, details, and horizontally scrollable tables.

Existing routes, form methods and fields, CSRF tokens, validation behavior, search IDs, pagination IDs, and fetch interactions remain in place.

## Responsive screenshots

The screenshots use 390 × 844 mobile, 768 × 1024 tablet, and 1440 × 1000 desktop viewports. The course and student tables scroll inside their containers on narrow screens. The document width matched each viewport at all three sizes.

Screenshots for the welcome, course list, student list, login, and registration pages remain in the local workspace as `workshop6-{welcome,courses,students,login,register}-{mobile,tablet,desktop}.png`. They are excluded from Git so they can be submitted separately.

## Verification

- `npm run build` completed successfully.
- `php artisan view:cache` completed successfully.
- `php artisan test --compact` passed: 10 tests and 59 assertions.
- `vendor/bin/pint --dirty --format agent` passed.
- Browser review at mobile, tablet, and desktop widths found no page-wide horizontal overflow.
