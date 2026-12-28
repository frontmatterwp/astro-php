<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4134 {
public static function f4134($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
C4075::f4075(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, 1);
$t2 = $l6 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l6 + 24; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l3 = ord($__astroCompiler_M[$t3]);
do {
do {
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l7 = (((unpack('P', $__astroCompiler_M, $t4)[1]) & 0xFFFFFFFF)) & 255;
$l8 = (int)(($l7 === 129));
$t5 = ($l8 === 0);
if ($t5) { break 1; }
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('P', $__astroCompiler_M, $t6)[1];
C3604::f3604($l1);
$t7 = $l5; $t8 = 1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$l7 = 0;
$t9 = $l1 + 552; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = ($l7 !== 110);
if ($t11) { break 3; }
$t12 = (($l3 & 255) !== 38);
if ($t12) { break 4; }
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l3 = ord($__astroCompiler_M[$t14]);
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
break 5;
} while (false);
$t16 = C3643::f3643($l1);
$l7 = $t16;
} while (false);
$t17 = $l1 + 296; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l9 = ord($__astroCompiler_M[$t17]);
$t18 = (($l9 & 254) === 162);
if ($t18) { break 4; }
$t19 = $l7;
if ($t19) { break 3; }
$t20 = ($l9 === 110);
if ($t20) { break 2; }
$t21 = C4135::f4135(($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
C3540::f3540(($l6 + 16) & 0xFFFFFFFF, $l1, $t21);
$t22 = $l6 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l4 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l6 + 16; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l3 = ord($__astroCompiler_M[$t23]);
} while (false);
$t24 = $l0; $t25 = $l3; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l0 + 4; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$__astroCompiler_G0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l7 = 0;
} while (false);
C4063::f4063(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l8, $l7);
$l3 = 15;
$t28 = $l6 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = unpack('V', $__astroCompiler_M, $t28)[1];
continue 2;
} while (false);
C4084::f4084($l6, $l1, $l2, $l3, $l4, 1, $l7);
$l3 = 26;
$t29 = $l6 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
