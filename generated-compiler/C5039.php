<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5039 {
public static function f5039($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 96);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$l5 = ($l0 + 24) & 0xFFFFFFFF;
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (5 & 31)) & 0xFFFFFFFF;
$l7 = 4294967288;
$l8 = 4294967295;
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l9 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l9;
$l9 = $l8;
do {
do {
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$l8 = ($l9 + 1) & 0xFFFFFFFF;
$t3 = ($l8 === 0);
if ($t3) { break 2; }
C5931::f5931($l3, $l5);
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ($l9 >= (unpack('V', $__astroCompiler_M, $t4)[1]));
if ($t5) { break 2; }
$t6 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l9 === 0);
if ($t7) { break 2; }
C5201::f5201($l4, 1141600, 2);
C4757::f4757(($l9 + $l7) & 0xFFFFFFFF, $l1, $l2);
C4747::f4747($l4, 125);
break 2;
} while (false);
C4747::f4747($l4, 96);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l9 = ($l0 + 32) & 0xFFFFFFFF;
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C5201::f5201($l4, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
