<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C580 {
public static function f580($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
$t0 = ($l1 < 2);
if ($t0) { break 1; }
do {
do {
do {
$t1 = ($l3 < (($l1 + 16) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l6 = $l1 >> (1 & 31);
$t2 = ($l1 > 15);
if ($t2) { break 2; }
$l4 = __mul32($l6, 12);
$l3 = ($l2 + $l4) & 0xFFFFFFFF;
$l4 = ($l0 + $l4) & 0xFFFFFFFF;
do {
$t3 = ($l1 <= 7);
if ($t3) { break 1; }
C572::f572($l0, $l2, $l3);
C572::f572($l4, $l3, $l3);
$l7 = 4;
break 4;
} while (false);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 8; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l2; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l4; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l3; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 8; $t15 = unpack('V', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l7 = 1;
break 3;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l2 + (__mul32($l1, 12))) & 0xFFFFFFFF;
C573::f573($l0, $l2, $l3, $l4);
$l8 = __mul32($l6, 12);
C573::f573(($l0 + $l8) & 0xFFFFFFFF, ($l2 + $l8) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF, $l4);
$l7 = 8;
} while (false);
$t16 = $l5 + 16; $t17 = 8589934592; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l5 + 24; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l9 = (0 - $l7) & 0xFFFFFFFF;
$l3 = __mul32($l7, 12);
$l10 = ($l2 + $l3) & 0xFFFFFFFF;
$l11 = ($l0 + $l3) & 0xFFFFFFFF;
$t20 = $l5 + 28; $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l12 = ($l1 - $l6) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C579::f579(($l5 + 8) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$t22 = $l5 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) !== 1);
if ($t23) { break 2; }
$t24 = $l5 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$l4 = ($l3) ? $l12 : $l6;
$l8 = ($l9 + ((($l4 > $l7)) ? $l4 : $l7)) & 0xFFFFFFFF;
$l13 = __mul32($l3, 12);
$l3 = ($l10 + $l13) & 0xFFFFFFFF;
$l4 = ($l11 + $l13) & 0xFFFFFFFF;
$l13 = ($l2 + $l13) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l8 === 0);
if ($t25) { continue 2; }
$t26 = $l4 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l3 + 8; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l3; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
C570::f570($l13, $l3, $l3);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
$l4 = ($l4 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C574::f574($l2, $l1, $l0, $l3);
} while (false);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
