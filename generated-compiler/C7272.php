<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7272 {
public static function f7272($l0, $l1, $l2, $l3, $l4) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__astroCompiler_G0 - 1072) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C7271::f7271(($l5 + 56) & 0xFFFFFFFF, $l1);
$t0 = $l5 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5 + 60; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 64; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$l8 = ($l7 + $l4) & 0xFFFFFFFF;
$l9 = $l8 >> (1 & 31);
$l10 = ($l9 + 4) & 0xFFFFFFFF;
$l11 = (($l10 < $l8)) ? $l10 : $l8;
$l12 = (($l9 < 4)) ? $l9 : 4;
$l13 = ($l9 - $l12) & 0xFFFFFFFF;
$l14 = ($l13 - $l2) & 0xFFFFFFFF;
$l15 = ($l13 - $l4) & 0xFFFFFFFF;
$l16 = ($l6 + $l13) & 0xFFFFFFFF;
$l17 = ($l4 + $l2) & 0xFFFFFFFF;
$l9 = 0;
$l10 = $l13;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l8 = ($l13 + $l9) & 0xFFFFFFFF;
$t4 = ($l8 >= $l11);
if ($t4) { break 1; }
$t5 = ($l8 < $l2);
if ($t5) { break 4; }
$t6 = ($l8 < $l17);
if ($t6) { break 3; }
$l8 = ($l15 + $l9) & 0xFFFFFFFF;
$t7 = ($l8 >= $l7);
if ($t7) { break 2; }
$l8 = ($l6 + (($l10 - $l4) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 9;
} while (false);
$l9 = ($l11 - $l13) & 0xFFFFFFFF;
$t8 = ($l9 >= 9);
if ($t8) { break 4; }
$t9 = C7325::f7325($l12, ($l5 + 64) & 0xFFFFFFFF, $l9);
$l8 = $t9;
do {
do {
$t10 = ($l12 === $l9);
if ($t10) { break 1; }
$l10 = $l12;
$t11 = $l8;
if ($t11) { break 2; }
} while (false);
$t12 = C7312::f7312($l12, ($l5 + 64) & 0xFFFFFFFF, $l9);
$l10 = $t12;
} while (false);
$t13 = C7318::f7318($l12, ($l5 + 64) & 0xFFFFFFFF, $l9);
$l8 = $t13;
do {
$t14 = ($l10 === 0);
if ($t14) { break 1; }
do {
$t15 = ($l8 === $l9);
if ($t15) { break 1; }
$t16 = ((($l12 - $l10) & 0xFFFFFFFF) >= (($l8 - $l12) & 0xFFFFFFFF));
if ($t16) { break 2; }
} while (false);
$l8 = $l10;
} while (false);
$t17 = $l5 + 64; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l9 = ($l8 + $l13) & 0xFFFFFFFF;
$t19 = ($l9 <= $l2);
if ($t19) { break 5; }
do {
$t20 = ($l9 <= $l17);
if ($t20) { break 1; }
$l9 = ($l9 - $l4) & 0xFFFFFFFF;
C1123::f1123(($l5 + 8) & 0xFFFFFFFF, $l6, $l7, $l9, 1197304);
$t21 = $l5 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l5 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C7313::f7313(($l5 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
C7319::f7319($l1, $l9);
C7274::f7274($l1, $l2, $l3, $l4);
break 11;
} while (false);
$l9 = ($l9 - $l2) & 0xFFFFFFFF;
C1123::f1123(($l5 + 32) & 0xFFFFFFFF, $l3, $l4, $l9, 1197320);
$t23 = $l5 + 32; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l5 + 36; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C7313::f7313(($l5 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1]);
C1123::f1123(($l5 + 24) & 0xFFFFFFFF, $l6, $l7, $l2, 1197336);
$t25 = $l5 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l5 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C7313::f7313(($l5 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
C7319::f7319($l1, $l2);
C7135::f7135(($l5 + 16) & 0xFFFFFFFF, $l3, $l4, $l9, 1197352);
$t27 = $l5 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l5 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C7313::f7313($l1, unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1]);
break 10;
} while (false);
C11779::f11779($l8, $l7, 1197400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l14 + $l9) & 0xFFFFFFFF;
$t29 = ($l8 >= $l4);
if ($t29) { break 4; }
$l8 = ($l3 + (($l10 - $l2) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 6;
} while (false);
$t30 = ($l8 < $l7);
if ($t30) { break 4; }
C11779::f11779($l8, $l7, 1197432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l9, 8, 1197288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3087::f3087(($l5 + 48) & 0xFFFFFFFF, $l6, $l7, $l9, $l2, 1197368);
$t31 = $l5 + 48; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l5 + 52; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C7313::f7313(($l5 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1]);
C7313::f7313(($l5 + 64) & 0xFFFFFFFF, $l3, $l4);
C1123::f1123(($l5 + 40) & 0xFFFFFFFF, $l6, $l7, $l2, 1197384);
$t33 = $l5 + 40; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l5 + 44; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
C7313::f7313(($l5 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1]);
C7319::f7319($l1, $l9);
break 5;
} while (false);
C11779::f11779($l8, $l4, 1197416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l16 + $l9) & 0xFFFFFFFF;
} while (false);
do {
$t35 = ($l9 >= 8);
if ($t35) { break 1; }
$t36 = $l8; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = (((($l5 + 64) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF); $t38 = ord($__astroCompiler_M[$t36]); if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779(8, 8, 1197448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t39 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ((unpack('V', $__astroCompiler_M, $t39)[1]) < 1005);
if ($t40) { break 1; }
$t41 = $l1 + 8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ((unpack('V', $__astroCompiler_M, $t41)[1]) > 1004);
if ($t42) { break 1; }
C7324::f7324($l1);
} while (false);
__copy($__astroCompiler_M, $l0, ($l5 + 64) & 0xFFFFFFFF, 1008);
$__astroCompiler_G0 = ($l5 + 1072) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
