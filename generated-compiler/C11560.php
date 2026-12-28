<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11560 {
public static function f11560() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l0 = 0;
$l1 = 0;
$l2 = 0;
$l0 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l0;
$t0 = 0 + 1280472; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
do {
$t3 = C11656::f11656($l0, $l1);
$t4 = $t3;
if ($t4) { break 1; }
do {
do {
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2;
if ($t6) { break 1; }
$t7 = 0 + 1280472; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C11656::f11656($l0, $l1);
$t11 = $t10;
if ($t11) { break 4; }
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = C11657::f11657(0);
$t14 = $t13;
if ($t14) { break 2; }
$t15 = ($l2 === 0);
if ($t15) { break 5; }
} while (false);
$t16 = 0 + 1280468; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = 0 + 1280468; $t18 = ($l1) ? $l1 : $l2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
do {
$t19 = $l1;
if ($t19) { break 1; }
$l1 = $l2;
break 6;
} while (false);
$t20 = C11657::f11657($l2);
$t21 = ($t20 === 0);
if ($t21) { break 5; }
} while (false);
C11561::f11561();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11548::f11548(($l0 + 4) & 0xFFFFFFFF, ($l0 + 15) & 0xFFFFFFFF, 1235759, 95);
C9493::f9493(($l0 + 4) & 0xFFFFFFFF);
C11543::f11543();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11548::f11548(($l0 + 4) & 0xFFFFFFFF, ($l0 + 15) & 0xFFFFFFFF, 1235759, 95);
C9493::f9493(($l0 + 4) & 0xFFFFFFFF);
C11543::f11543();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11548::f11548(($l0 + 4) & 0xFFFFFFFF, ($l0 + 15) & 0xFFFFFFFF, 1234768, 155);
C9493::f9493(($l0 + 4) & 0xFFFFFFFF);
C11543::f11543();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l0 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
