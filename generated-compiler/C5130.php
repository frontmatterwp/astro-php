<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5130 {
public static function f5130($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = 0;
do {
$t0 = ($l4 >= $l3);
if ($t0) { break 1; }
$l3 = ($l2 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = $l3 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$l3 = 0;
$l6 = $l7;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = ($l6 > 1);
if ($t4) { break 1; }
do {
do {
$l2 = ($l8 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l6 === $l4);
if ($t6) { break 1; }
$l6 = (((int)(($l6 > $l4))) - ((int)(($l6 < $l4)))) & 0xFFFFFFFF;
break 2;
} while (false);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$l6 = (((int)(($l6 > $l5))) - ((int)(($l6 < $l5)))) & 0xFFFFFFFF;
} while (false);
$t8 = $l6;
if ($t8) { break 3; }
$l6 = ((($l8 + (__mul32($l3, 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l9 = (int)(((($l3 + 4294967295) & 0xFFFFFFFF) < $l7));
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = $l3;
$t9 = ($l2 === 0);
if ($t9) { break 2; }
$t10 = ($l9 === 0);
if ($t10) { break 7; }
$t11 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) !== $l4);
if ($t12) { break 2; }
$l3 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l10 = ($l6 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967272) & 0xFFFFFFFF;
$t13 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === $l5);
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = ($l2 < $l7);
if ($t15) { break 4; }
break 6;
} while (false);
do {
do {
$l2 = $l6 >> (1 & 31);
$l10 = ($l2 + $l3) & 0xFFFFFFFF;
$l9 = ($l8 + (__mul32($l10, 24))) & 0xFFFFFFFF;
$t16 = $l9; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l11 === $l4);
if ($t17) { break 1; }
$l9 = (int)(($l11 > $l4));
break 2;
} while (false);
$t18 = $l9 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = (int)(((unpack('V', $__astroCompiler_M, $t18)[1]) > $l5));
} while (false);
$l3 = ($l9) ? $l3 : $l10;
$l6 = ($l6 - $l2) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l3 + ((int)(($l6 === 4294967295)))) & 0xFFFFFFFF;
$t19 = ($l6 === 0);
if ($t19) { break 3; }
$l2 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l6 = ($l8 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t20 = $l6 + 16; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 20; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l6 + 8; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 12; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l6; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 4; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$l6 = 1;
break 3;
} while (false);
C11779::f11779(($l2 + 4294967295) & 0xFFFFFFFF, $l7, 1142520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
} while (false);
$t29 = $l0; $t30 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
