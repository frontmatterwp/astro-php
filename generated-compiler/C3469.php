<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3469 {
public static function f3469($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = ($l1 + (((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === $l3);
if ($t2) { break 2; }
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
C5931::f5931($l2, ($l5 + 8) & 0xFFFFFFFF);
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l1 === 0);
if ($t8) { break 2; }
$t9 = $l6 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3407::f3407($l0, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l5 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C3407::f3407($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
$l1 = $l4;
continue 5;
} while (false);
C3412::f3412($l0, ($l5 + 8) & 0xFFFFFFFF);
$l1 = $l4;
$t11 = $l5 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l6 === 0);
if ($t12) { continue 4; }
C3407::f3407($l0, ($l6 + 8) & 0xFFFFFFFF);
$l1 = $l4;
continue 4;
} while (false);
C3413::f3413($l0, ($l5 + 28) & 0xFFFFFFFF);
$l1 = $l4;
continue 3;
} while (false);
C3413::f3413($l0, ($l5 + 24) & 0xFFFFFFFF);
$l1 = $l4;
continue 2;
} while (false);
C3413::f3413($l0, ($l5 + 36) & 0xFFFFFFFF);
$l1 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
