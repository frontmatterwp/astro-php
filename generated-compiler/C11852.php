<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11852 {
public static function f11852($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l0 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = ($l0 < 1000);
if ($t1) { break 1; }
$l3 = 1;
$l4 = __divu($l0, 10000);
$l5 = ($l0 - (__mul32($l4, 10000))) & 0xFFFFFFFF;
$l6 = __divu(($l5 & 65535), 100);
$t2 = (($l6 << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 12; $t4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = ((((($l5 - (__mul32($l6, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 14; $t7 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8)); if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
break 2;
} while (false);
$l3 = 5;
$l4 = $l0;
$t8 = ($l0 < 10);
if ($t8) { break 1; }
$l4 = __divu($l0, 100);
$t9 = ((((($l0 - (__mul32($l4, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 14; $t11 = (ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$l3 = 3;
} while (false);
do {
do {
$t12 = ($l0 === 0);
if ($t12) { break 1; }
$t13 = ($l4 === 0);
if ($t13) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t14 = (($l4 << (1 & 31)) & 0xFFFFFFFF) + 1259099; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (((($l2 + 11) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t16 = ord($__astroCompiler_M[$t14]); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
} while (false);
$t17 = C11790::f11790($l1, 1, 1, 0, ((($l2 + 11) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (5 - $l3) & 0xFFFFFFFF);
$l0 = $t17;
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
