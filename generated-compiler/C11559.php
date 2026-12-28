<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11559 {
public static function f11559($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l0 = ord($__astroCompiler_M[$t2]);
C11582::f11582(($l2 + 4) & 0xFFFFFFFF);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('P', $__astroCompiler_M, $t3)[1];
do {
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l1 !== 4294967295);
if ($t5) { break 1; }
$t6 = (($l5 & 255) !== 3);
if ($t6) { break 1; }
C11860::f11860(($l2 + 12) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = (__indirect($l3, 'I32,I32,I32->I32'))($l4, 1235432, 17);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = $l0 & 1;
if ($t10) { break 2; }
$t11 = (__indirect($l3, 'I32,I32,I32->I32'))($l4, 1235449, 88);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$l4 = 1;
$t13 = (__s32($l1) > __s32(0));
if ($t13) { break 2; }
break 3;
} while (false);
$l4 = 0;
$t14 = (__s32($l1) <= __s32(0));
if ($t14) { break 2; }
} while (false);
C70::f70(($l5 & 0xFFFFFFFF), $l1, 1);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
