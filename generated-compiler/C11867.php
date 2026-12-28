<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11867 {
public static function f11867($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = $l3 & 4294967295;
$l6 = $l1 & 4294967295;
$l7 = __mul64($l5, $l6);
$l8 = __shru64($l3, 32);
$l6 = __mul64($l8, $l6);
$l9 = __shru64($l1, 32);
$l5 = __add64($l6, (__mul64($l5, $l9)));
$l10 = __add64($l7, ($l5 << (32 & 63)));
$t0 = $l0; $t1 = $l10; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l0 + 8; $t3 = __add64((__add64((__add64((__mul64($l8, $l9)), (((((int)(__ltu64($l5, $l6)))) << (32 & 63)) | (__shru64($l5, 32))))), (((int)(__ltu64($l10, $l7)))))), (__add64((__mul64($l4, $l1)), (__mul64($l3, $l2))))); if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
