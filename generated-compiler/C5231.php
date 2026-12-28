<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5231 {
public static function f5231($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 303) & 0xFFFFFFFF;
$l4 = __divu($l3, 28);
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t0 = $l5 + 1145000; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = (((($l3 - (__mul32($l4, 28))) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) + 1144768; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('P', $__astroCompiler_M, $t1)[1];
C11867::f11867($l2, $l6, 0, $l7, 0);
$t2 = $l5 + 1144992; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('P', $__astroCompiler_M, $t2)[1];
C11867::f11867(($l2 + 16) & 0xFFFFFFFF, $l8, 0, $l7, 0);
do {
$l9 = __mul64($l8, $l7);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l8 = __add64($l9, (unpack('P', $__astroCompiler_M, $t3)[1]));
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l9 = __add64((((int)(__ltu64($l8, $l9)))), (unpack('P', $__astroCompiler_M, $t4)[1]));
$t5 = ($l9 < 0);
if ($t5) { break 1; }
$l9 = ($l9 << (1 & 63)) | (__shru64($l8, 63));
$l8 = ($l8 << (1 & 63)) | (__shru64((__mul64($l6, $l7)), 63));
} while (false);
$t6 = $l0; $t7 = $l9; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$l1 = ($l1 + 293) & 0xFFFFFFFF;
$t8 = (($l1 >> (3 & 31)) & 536870908) + 1145360; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 8; $t10 = __sub64($l8, ((((unpack('V', $__astroCompiler_M, $t8)[1]) >> ($l1 & 31)) & 1))); if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
