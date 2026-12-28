<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11846 {
public static function f11846($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 & 33554432;
if ($t2) { break 1; }
$t3 = $l3 & 67108864;
if ($t3) { break 2; }
$t4 = C11766::f11766($l0, $l1);
$l0 = $t4;
break 3;
} while (false);
$t5 = $l0; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('P', $__astroCompiler_M, $t5)[1];
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ((($l4 & 0xFFFFFFFF)) & 15) + 1257632; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (((($l2 + $l0) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF); $t8 = ord($__astroCompiler_M[$t6]); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l4 = __shru64($l4, 4);
$t9 = ($l4 !== 0);
if ($t9) { continue 1; }
break;
}
$t10 = C11790::f11790($l1, 1, 1280096, 2, ((($l2 + $l0) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t10;
break 2;
} while (false);
$t11 = $l0; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('P', $__astroCompiler_M, $t11)[1];
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ((($l4 & 0xFFFFFFFF)) & 15) + 1280098; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = (((($l2 + $l0) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF); $t14 = ord($__astroCompiler_M[$t12]); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l4 = __shru64($l4, 4);
$t15 = ($l4 !== 0);
if ($t15) { continue 1; }
break;
}
$t16 = C11790::f11790($l1, 1, 1280096, 2, ((($l2 + $l0) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t16;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
