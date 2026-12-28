<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2693 {
public static function f2693($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
C1510::f1510($l0);
do {
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$l3 = ($l0 + 12) & 0xFFFFFFFF;
C7161::f7161($l3);
C7162::f7162($l3);
} while (false);
C1509::f1509(($l0 + 24) & 0xFFFFFFFF);
C1509::f1509(($l0 + 36) & 0xFFFFFFFF);
C1509::f1509(($l0 + 48) & 0xFFFFFFFF);
C1509::f1509(($l0 + 60) & 0xFFFFFFFF);
C1509::f1509(($l0 + 72) & 0xFFFFFFFF);
C70::f70($l0, 88, 4);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
