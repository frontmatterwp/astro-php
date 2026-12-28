<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11857 {
public static function f11857($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 & 33554432;
if ($t1) { break 1; }
$t2 = $l3 & 67108864;
if ($t2) { break 2; }
$t3 = C11804::f11804($l0, $l1);
$l0 = $t3;
break 3;
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l3 & 15) + 1257632; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t7 = ord($__astroCompiler_M[$t5]); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = $l3 >> (4 & 31);
$t8 = $l3;
if ($t8) { continue 1; }
break;
}
$t9 = C11790::f11790($l1, 1, 1280096, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t9;
break 2;
} while (false);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l3 & 15) + 1280098; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); $t13 = ord($__astroCompiler_M[$t11]); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = $l3 >> (4 & 31);
$t14 = $l3;
if ($t14) { continue 1; }
break;
}
$t15 = C11790::f11790($l1, 1, 1280096, 2, ((((($l2 + 8) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t15;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
