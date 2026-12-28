<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1158 {
public static function f1158($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$l7 = 0;
$t0 = $l6 + 68; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 64; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l8 = 255;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t4 = ($l2 === $l3);
if ($t4) { break 1; }
$l9 = ($l2 + 8) & 0xFFFFFFFF;
$t5 = C6142::f6142($l2);
$l10 = $t5;
$t6 = $l10; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l11 = ord($__astroCompiler_M[$t6]);
$t7 = ((($l11 << (6 & 31)) & 0xFFFFFFFF) | ($l11 >> (2 & 31))) & 207;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 4; } elseif ($t7 === 2) { break 6; } elseif ($t7 === 3) { break 5; } elseif ($t7 === 4) { break 6; } elseif ($t7 === 5) { break 6; } elseif ($t7 === 6) { break 6; } elseif ($t7 === 7) { break 6; } elseif ($t7 === 8) { break 3; } else { break 6; }
} while (false);
$t8 = (($l8 & 255) !== 255);
if ($t8) { break 7; }
$t9 = $l5 + 352; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C1159::f1159(($l6 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t9)[1]);
$l8 = 28;
$t10 = $l6 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
break 7;
} while (false);
C1160::f1160(($l6 + 32) & 0xFFFFFFFF, $l5);
$l8 = 7;
$t11 = $l6 + 36; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
break 6;
} while (false);
C1160::f1160(($l6 + 56) & 0xFFFFFFFF, $l5);
$l8 = 7;
$t12 = $l6 + 60; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
break 5;
} while (false);
$l2 = $l9;
$t13 = ($l4 === 0);
if ($t13) { continue 3; }
$t14 = $l5 + 352; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C1159::f1159(($l6 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1]);
$l8 = 28;
$t15 = $l6 + 44; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
break 4;
} while (false);
$l2 = $l9;
$t16 = $l4;
if ($t16) { continue 2; }
C1160::f1160(($l6 + 48) & 0xFFFFFFFF, $l5);
$l8 = 7;
$t17 = $l6 + 52; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
break 3;
} while (false);
C1161::f1161(($l6 + 24) & 0xFFFFFFFF, $l1, $l10, $l5);
$t18 = $l6 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l6 + 76; $t20 = $l9; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l6 + 24; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l11 = ord($__astroCompiler_M[$t21]);
$t22 = $l6 + 72; $t23 = $l11; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
do {
do {
do {
do {
$t24 = ($l11 !== 7);
if ($t24) { break 1; }
$t25 = C1162::f1162(($l9 + 8) & 0xFFFFFFFF, 1094576);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$l7 = $l9;
break 2;
} while (false);
$t27 = (($l8 & 255) === 255);
if ($t27) { break 2; }
$t28 = C6287::f6287(($l6 + 64) & 0xFFFFFFFF, ($l6 + 72) & 0xFFFFFFFF);
$t29 = $t28;
if ($t29) { break 3; }
C1160::f1160(($l6 + 16) & 0xFFFFFFFF, $l5);
$t30 = $l6 + 20; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l7 = unpack('V', $__astroCompiler_M, $t30)[1];
} while (false);
$l8 = 7;
break 4;
} while (false);
$t31 = $l6 + 68; $t32 = $l9; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l6 + 64; $t34 = $l11; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$l7 = $l9;
$l8 = $l11;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t35 = $l0 + 4; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = $l8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$__astroCompiler_G0 = ($l6 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
