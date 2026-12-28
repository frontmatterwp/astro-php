<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4066 {
public static function f4066($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l9 = unpack('P', $__astroCompiler_M, $t0)[1];
$l3 = ($l9 & 0xFFFFFFFF);
$l4 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
$t1 = ($l4 > 6);
if ($t1) { break 1; }
$l10 = $l9 & 4294967296;
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l9 = unpack('P', $__astroCompiler_M, $t3)[1];
$l5 = ($l9 & 0xFFFFFFFF);
$l6 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + $l5) & 0xFFFFFFFF;
$l7 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l8 = ($l7 - $l5) & 0xFFFFFFFF;
do {
do {
$t4 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 29) === 0);
if ($t4) { break 1; }
C4067::f4067($l2, $l6, $l8, $l3, (int)(($l10 !== 0)));
break 2;
} while (false);
C4068::f4068($l2, $l6, $l8, (int)(($l10 !== 0)));
} while (false);
do {
do {
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C4069::f4069(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], $l5, $l7);
C3536::f3536($l1, $t9);
$l11 = 0.0;
break 2;
} while (false);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l11 = unpack('e', $__astroCompiler_M, $t10)[1];
} while (false);
$l5 = 1;
do {
do {
do {
do {
do {
do {
$t11 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t11 === 0) { break 6; } elseif ($t11 === 1) { break 1; } elseif ($t11 === 2) { break 2; } elseif ($t11 === 3) { break 3; } elseif ($t11 === 4) { break 4; } elseif ($t11 === 5) { break 5; } elseif ($t11 === 6) { break 5; } else { break 6; }
} while (false);
$l5 = 0;
break 5;
} while (false);
$l5 = 2;
break 4;
} while (false);
$l5 = 3;
break 3;
} while (false);
$l5 = 4;
break 2;
} while (false);
$l5 = (int)((($l11 - (__ftrunc($l11))) == (0.0)));
} while (false);
C3604::f3604($l1);
$t12 = $l0 + 28; $t13 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l0 + 24; $t15 = 4294967295; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 20; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 16; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 8; $t21 = $l11; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__stb($__astroCompiler_M, $t20, pack('e', $t21));
$t22 = $l0; $t23 = $l9; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1113514, 40, 1115188);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
