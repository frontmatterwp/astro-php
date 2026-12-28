<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11801 {
public static function f11801($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = $l1;
$l5 = $l3;
do {
$t0 = ($l1 < 1000);
if ($t0) { break 1; }
$l6 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l5 = $l3;
$l4 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l6 + $l5) & 0xFFFFFFFF;
$l8 = $l4;
$l4 = __divu($l8, 10000);
$l9 = ($l8 - (__mul32($l4, 10000))) & 0xFFFFFFFF;
$l10 = __divu(($l9 & 65535), 100);
$t1 = (($l10 << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$t2 = $l7; $t3 = (ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8)); if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255);
$t4 = ((((($l9 - (__mul32($l10, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$t5 = (($l7 + 2) & 0xFFFFFFFF); $t6 = (ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8)); if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t7 = ($l8 > 9999999);
if ($t7) { continue 1; }
break;
}
} while (false);
do {
do {
$t8 = ($l4 > 9);
if ($t8) { break 1; }
$l8 = $l4;
break 2;
} while (false);
$l5 = ($l5 + 4294967294) & 0xFFFFFFFF;
$l8 = __divu(($l4 & 65535), 100);
$t9 = ((((($l4 - (__mul32($l8, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = (($l2 + $l5) & 0xFFFFFFFF); $t11 = (ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
} while (false);
do {
do {
$t12 = ($l1 === 0);
if ($t12) { break 1; }
$t13 = ($l8 === 0);
if ($t13) { break 2; }
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t14 = (($l8 << (1 & 31)) & 0xFFFFFFFF) + 1259099; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (($l2 + $l5) & 0xFFFFFFFF); $t16 = ord($__astroCompiler_M[$t14]); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
} while (false);
$t17 = $l0 + 4; $t18 = ($l3 - $l5) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = ($l2 + $l5) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
