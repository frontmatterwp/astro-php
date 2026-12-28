<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C796 {
public static function f796($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l4 = ($l0 + 144) & 0xFFFFFFFF;
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t1)[1]), 36);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 20) & 0xFFFFFFFF;
$t3 = (($l3 << (2 & 31)) & 0xFFFFFFFF) + 1094312; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 1094304; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l7 = ord($__astroCompiler_M[$t4]);
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l5 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = $l3;
if ($t6) { break 1; }
C11382::f11382($l4, $l6, $l7);
C11382::f11382($l4, 1082335, 1);
break 2;
} while (false);
C11382::f11382($l4, 1081542, 2);
} while (false);
C255::f255(($l2 + 20) & 0xFFFFFFFF, ($l1 + 4294967284) & 0xFFFFFFFF);
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C11382::f11382($l4, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
do {
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 255);
if ($t10) { break 1; }
C11382::f11382($l4, 1083930, 3);
C772::f772($l0, $l1);
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967260) & 0xFFFFFFFF;
$l1 = ($l1 + 36) & 0xFFFFFFFF;
C20::f20(($l2 + 20) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
