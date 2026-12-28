<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4030 {
public static function f4030($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 48; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 64; $t3 = ($l2 - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 60; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$l4 = $l2;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t5 = ($l3 >= $l4);
if ($t5) { break 1; }
$t6 = $l1 + 52; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l4 + $l6) & 0xFFFFFFFF;
$t7 = ($l7 === $l5);
if ($t7) { break 2; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t8 = $l7; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (ord($__astroCompiler_M[$t8])) + 1135296; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 0);
if ($t10) { continue 1; }
break;
}
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t11 = $l1 + 56; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 5;
} while (false);
$l8 = ($l4 + 32) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = ($l6 === 32);
if ($t13) { break 3; }
$l7 = ($l4 + $l6) & 0xFFFFFFFF;
$l5 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l5;
$t14 = $l7; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (ord($__astroCompiler_M[$t14])) + 1135296; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 0);
if ($t16) { continue 1; }
break;
}
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l6 = ($l4 + $l6) & 0xFFFFFFFF;
$t17 = $l1 + 56; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = ($l6 !== $l2);
if ($t19) { break 3; }
$t20 = C3776::f3776($l1);
break 3;
} while (false);
$l4 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3984::f3984($l0, $l1, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
