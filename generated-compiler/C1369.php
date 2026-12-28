<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1369 {
public static function f1369($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 16) & 0xFFFFFFFF;
$l5 = ($l1 + 8) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = ($l6 + 4294967043) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } else { break 1; }
} while (false);
$t2 = $l1 + 8; $t3 = (($l6 === 255)) ? 4294967294 : 4294967295; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = ($l6 === 255);
if ($t4) { break 1; }
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
break 3;
} while (false);
do {
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 1; }
C1190::f1190(($l3 + 8) & 0xFFFFFFFF, $l4);
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l6 = ord($__astroCompiler_M[$t8]);
$t9 = ($l6 === 255);
if ($t9) { break 1; }
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
break 3;
} while (false);
C1370::f1370($l5);
$t11 = $l5; $t12 = 253; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
} while (false);
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l6 = ord($__astroCompiler_M[$t13]);
$t14 = ($l6 === 254);
if ($t14) { break 3; }
$t15 = $l1; $t16 = 255; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = ($l6 === 255);
if ($t17) { break 3; }
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l7 = unpack('V', $__astroCompiler_M, $t18)[1];
} while (false);
do {
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l8 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ($l8 !== (unpack('V', $__astroCompiler_M, $t20)[1]));
if ($t21) { break 1; }
C1371::f1371($l0, $l1);
} while (false);
$t22 = $l0 + 4; $t23 = ($l8 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l8 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t25 = $l8 + 4; $t26 = $l7; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l8; $t28 = $l6; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1370::f1370($l5);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
