<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C776 {
public static function f776($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083986, 2);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((unpack('V', $__astroCompiler_M, $t2)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l1 === 0);
if ($t4) { break 2; }
C774::f774($l0, $l4);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11382::f11382($l3, 1083689, 1);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
