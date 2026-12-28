<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4797 {
public static function f4797($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t0)[1]) + 8) & 0xFFFFFFFF);
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = ((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l1 = ord($__astroCompiler_M[$t2]);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l4 === 0);
if ($t4) { break 2; }
C6306::f6306($l3, $l0);
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C4744::f4744($l2, unpack('V', $__astroCompiler_M, $t5)[1]);
C4745::f4745($l2);
C4798::f4798($l0, $l2, $l1);
C4799::f4799($l2);
C4749::f4749($l2);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
