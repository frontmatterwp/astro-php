<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C789 {
public static function f789($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C777::f777($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1083850, 2);
} while (false);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083705, 1);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$l5 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l4 === 0);
if ($t4) { break 2; }
do {
$t5 = $l5 & 1;
if ($t5) { break 1; }
C11382::f11382($l3, 1081542, 2);
} while (false);
$l5 = $l1;
do {
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 64);
if ($t7) { break 1; }
C11382::f11382($l3, 1083711, 3);
$t8 = (($l1 + 4) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
C772::f772($l0, $l5);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11382::f11382($l3, 1080236, 1);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
