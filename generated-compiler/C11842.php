<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11842 {
public static function f11842($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 10;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l0 = (__s32($l4) >> (31 & 31)) & 0xFFFFFFFF;
$l5 = (($l4 ^ $l0) - $l0) & 0xFFFFFFFF;
$t1 = ($l5 < 1000);
if ($t1) { break 1; }
$l3 = 10;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l0 = $l5;
$l5 = __divu($l0, 10000);
$l7 = ($l0 - (__mul32($l5, 10000))) & 0xFFFFFFFF;
$l8 = __divu(($l7 & 65535), 100);
$t2 = (($l8 << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = (($l6 + 4294967292) & 0xFFFFFFFF); $t4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = ((((($l7 - (__mul32($l8, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$t6 = (($l6 + 4294967294) & 0xFFFFFFFF); $t7 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8)); if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t8 = ($l0 > 9999999);
if ($t8) { continue 1; }
break;
}
} while (false);
do {
do {
$t9 = ($l5 > 9);
if ($t9) { break 1; }
$l0 = $l5;
break 2;
} while (false);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l0 = __divu(($l5 & 65535), 100);
$t10 = ((((($l5 - (__mul32($l0, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$t11 = (((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t12 = (ord($__astroCompiler_M[$t10]) | (ord($__astroCompiler_M[$t10 + 1]) << 8)); if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255);
} while (false);
do {
do {
$t13 = ($l4 === 0);
if ($t13) { break 1; }
$t14 = ($l0 === 0);
if ($t14) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t15 = (($l0 << (1 & 31)) & 0xFFFFFFFF) + 1259099; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = (((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t17 = ord($__astroCompiler_M[$t15]); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
} while (false);
$t18 = C11790::f11790($l1, ($l4 ^ 4294967295) >> (31 & 31), 1, 0, ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (10 - $l3) & 0xFFFFFFFF);
$l3 = $t18;
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
