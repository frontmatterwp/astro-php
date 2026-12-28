<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7288 {
public static function f7288($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$l3 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = $l0 + 984; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = ($l4 < 2);
if ($t3) { break 1; }
C7250::f7250(($l1 + 24) & 0xFFFFFFFF, $l3);
do {
do {
do {
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t4 = $l1 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l5 >= $l6);
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (((unpack('V', $__astroCompiler_M, $t6)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l6 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { break 2; }
$t10 = $l6 + 992; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) < 13);
if ($t11) { break 3; }
break 4;
} while (false);
C11779::f11779($l5, $l6, 1197208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7271::f7271(($l1 + 16) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) > 470);
if ($t13) { break 2; }
} while (false);
$t14 = C7276::f7276($l3, ($l4 + 4294967294) & 0xFFFFFFFF, $l5);
$l2 = $l2 | $t14;
} while (false);
C7253::f7253(($l1 + 8) & 0xFFFFFFFF, $l3);
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l4 === 0);
if ($t16) { break 3; }
$t17 = $l1 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = ((((unpack('V', $__astroCompiler_M, $t17)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t18 = ($l4 === 0);
if ($t18) { break 3; }
$t19 = C7254::f7254($l4);
$t20 = C7288::f7288($t19);
$t21 = $t20;
if ($t21) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
$s0 = $l2 & 1;
return $s0;
} while (false);
C11809::f11809(1197224);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
