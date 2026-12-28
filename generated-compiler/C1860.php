<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1860 {
public static function f1860($l0, $l1) {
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
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
C5931::f5931($l2, ($l4 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
C1820::f1820($l0, ($l4 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t6 = $l4 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l5 === 0);
if ($t7) { break 1; }
C1816::f1816($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t8 = $l4 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C1856::f1856($l0, unpack('V', $__astroCompiler_M, $t8)[1]);
break 4;
} while (false);
do {
$t9 = $l4 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l5 === 0);
if ($t10) { break 1; }
C1816::f1816($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t11 = $l4 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C1856::f1856($l0, unpack('V', $__astroCompiler_M, $t11)[1]);
break 3;
} while (false);
C2025::f2025($l0, $l4);
break 2;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
