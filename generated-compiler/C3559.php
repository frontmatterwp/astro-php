<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3559 {
public static function f3559($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
$t3 = ($l4 === 27);
if ($t3) { break 2; }
break 3;
} while (false);
C4422::f4422(($l2 + 32) & 0xFFFFFFFF, $l1, 0);
$t4 = $l2 + 36; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 32; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
break 5;
} while (false);
C3985::f3985(($l2 + 48) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 56; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) + 4294967189) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 1; } elseif ($t7 === 3) { break 2; } else { break 1; }
} while (false);
$l4 = 0;
C4136::f4136(($l2 + 48) & 0xFFFFFFFF, $l1, 1, 0);
do {
$t8 = C4242::f4242($l1);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = $l2 + 64; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$t11 = ((((ord($__astroCompiler_M[$t10]) | (ord($__astroCompiler_M[$t10 + 1]) << 8))) & 61407) === 0);
if ($t11) { break 1; }
C3902::f3902($l1, ($l2 + 48) & 0xFFFFFFFF, 32, 1);
} while (false);
$t12 = C4240::f4240($l1, 41);
$t13 = $t12;
if ($t13) { break 3; }
do {
$t14 = C4240::f4240($l1, 44);
$t15 = $t14;
if ($t15) { break 1; }
C4441::f4441(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, ($l2 + 48) & 0xFFFFFFFF);
$t16 = $l2 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l4 = ord($__astroCompiler_M[$t17]);
break 5;
} while (false);
C4442::f4442(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, 2);
$l4 = 4;
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
break 4;
} while (false);
C3737::f3737($l1, ($l2 + 48) & 0xFFFFFFFF, 32);
$t19 = C4244::f4244($l1, $l3, ($l2 + 48) & 0xFFFFFFFF);
$l1 = $t19;
break 3;
} while (false);
C4422::f4422(($l2 + 40) & 0xFFFFFFFF, $l1, 1);
$t20 = $l2 + 44; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l2 + 40; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l4 = ord($__astroCompiler_M[$t21]);
break 2;
} while (false);
C4442::f4442(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 1);
$l4 = 4;
$t22 = $l2 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
} while (false);
$t23 = $l0; $t24 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l0 + 4; $t26 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
