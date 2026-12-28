<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11859 {
public static function f11859($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 4; $t2 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 & 33554432;
if ($t4) { break 1; }
$t5 = $l3 & 67108864;
if ($t5) { break 2; }
$t6 = C11804::f11804(($l2 + 4) & 0xFFFFFFFF, $l1);
$l0 = $t6;
break 3;
} while (false);
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l0 & 15) + 1257632; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t9 = ord($__astroCompiler_M[$t7]); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l0 = $l0 >> (4 & 31);
$t10 = $l0;
if ($t10) { continue 1; }
break;
}
$t11 = C11790::f11790($l1, 1, 1280096, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$l0 = $t11;
break 2;
} while (false);
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l0 & 15) + 1280098; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = (((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t14 = ord($__astroCompiler_M[$t12]); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l0 = $l0 >> (4 & 31);
$t15 = $l0;
if ($t15) { continue 1; }
break;
}
$t16 = C11790::f11790($l1, 1, 1280096, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l3) & 0xFFFFFFFF);
$l0 = $t16;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
