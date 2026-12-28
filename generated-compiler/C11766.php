<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11766 {
public static function f11766($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 20;
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('P', $__astroCompiler_M, $t0)[1];
$l7 = $l6;
do {
$t1 = __ltu64($l6, 1000);
if ($t1) { break 1; }
$l3 = 20;
$l7 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = ((($l2 + 12) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l8 = $l7;
$l7 = __divu64($l8, 10000);
$l4 = ((__sub64($l8, (__mul64($l7, 10000)))) & 0xFFFFFFFF);
$l5 = __divu(($l4 & 65535), 100);
$t2 = (($l5 << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = (($l0 + 4294967292) & 0xFFFFFFFF); $t4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = ((((($l4 - (__mul32($l5, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$t6 = (($l0 + 4294967294) & 0xFFFFFFFF); $t7 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8)); if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t8 = __ltu64(9999999, $l8);
if ($t8) { continue 1; }
break;
}
} while (false);
do {
$t9 = !__ltu64(9, $l7);
if ($t9) { break 1; }
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l0 = ($l7 & 0xFFFFFFFF);
$t10 = $l0;
$l0 = __divu(($l0 & 65535), 100);
$t11 = ((((($t10 - (__mul32($l0, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$t12 = (((($l2 + 12) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t13 = (ord($__astroCompiler_M[$t11]) | (ord($__astroCompiler_M[$t11 + 1]) << 8)); if ($t12 < 0 || $t12 + 2 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255);
$l7 = $l0;
} while (false);
do {
do {
$t14 = ($l6 === 0);
if ($t14) { break 1; }
$t15 = ($l7 === 0);
if ($t15) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t16 = (((($l7 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1259099; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = (((($l2 + 12) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t18 = ord($__astroCompiler_M[$t16]); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
} while (false);
$t19 = C11790::f11790($l1, 1, 1, 0, ((($l2 + 12) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (20 - $l3) & 0xFFFFFFFF);
$l3 = $t19;
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
