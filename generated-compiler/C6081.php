<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6081 {
public static function f6081($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l6 = ((($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$t2 = $l6; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = unpack('V', $__astroCompiler_M, $t2)[1];
if ($t3) { break 1; }
$l6 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = $l6;
if ($t4) { break 1; }
$l2 = 0;
break 3;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t5 = $l9; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { continue 1; }
break;
}
do {
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t7 = ($l6 > $l2);
if ($t7) { break 1; }
$l2 = $l6;
break 2;
} while (false);
C11770::f11770(0, $l6, $l2, 1155432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$l6 = ((($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t9 = ($l6 === 0);
if ($t9) { break 1; }
$t10 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 1; }
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l8 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t12 = $l6;
if ($t12) { break 1; }
$l4 = 0;
break 3;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t13 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === 0);
if ($t14) { continue 1; }
break;
}
do {
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t15 = ($l6 > $l4);
if ($t15) { break 1; }
$l4 = $l6;
break 2;
} while (false);
C11770::f11770(0, $l6, $l4, 1155448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t16 = C6061::f6061($l1, $l2, $l3, $l4);
$t17 = $t16 & 255;
if ($t17 === 0) { break 2; } elseif ($t17 === 1) { break 3; } else { break 1; }
} while (false);
C6021::f6021(($l5 + 20) & 0xFFFFFFFF, $l3, $l4);
$t18 = $l5 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l5 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C6062::f6062(unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1], $l1, $l2);
C6060::f6060(($l0 + 4) & 0xFFFFFFFF, ($l5 + 20) & 0xFFFFFFFF);
$t20 = $l0; $t21 = 0; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
break 3;
} while (false);
$t22 = $l0; $t23 = 1; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = 0 + 1154772; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 4; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = 0 + 1154780; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 12; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
C6021::f6021(($l5 + 8) & 0xFFFFFFFF, $l1, $l2);
$t30 = $l5 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l5 + 16; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C6062::f6062(unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], $l3, $l4);
C6060::f6060(($l0 + 4) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t32 = $l0; $t33 = 2; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
