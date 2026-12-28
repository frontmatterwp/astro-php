<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10574 {
public static function f10574($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 60; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l1);
C9957::f9957(($l2 + 64) & 0xFFFFFFFF, $l1, 16, 0, $l2);
do {
do {
do {
$t2 = $l2 + 64; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 4294967294);
if ($t3) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ((($l2 + 64) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
$t4 = $l0; $t5 = 1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C9324::f9324(($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
C10377::f10377(($l2 + 12) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF);
C11460::f11460(($l2 + 112) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 112; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 4294967295);
if ($t7) { break 2; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF, 52);
$t8 = $l0; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C7422::f7422(($l2 + 112) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
do {
$t10 = $l2 + 116; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) !== 16);
if ($t12) { break 1; }
C7422::f7422(($l2 + 112) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11753::f11753(1204335, 40, 1216084);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
