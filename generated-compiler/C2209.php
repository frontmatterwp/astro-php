<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2209 {
public static function f2209($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
C2356::f2356($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
C2151::f2151($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = ((unpack('V', $__astroCompiler_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
do {
$t7 = $l2; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) !== 1);
if ($t8) { break 1; }
C2179::f2179($l0, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l5 = ord($__astroCompiler_M[$t9]);
$t10 = ($l5 === 255);
if ($t10) { break 1; }
do {
do {
do {
$t11 = $l5;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 1; } elseif ($t11 === 2) { break 2; } elseif ($t11 === 3) { break 3; } else { break 4; }
} while (false);
$t12 = $l4 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C2211::f2211($l0, ((unpack('V', $__astroCompiler_M, $t12)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t13 = $l4 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C2209::f2209($l0, unpack('V', $__astroCompiler_M, $t13)[1]);
break 2;
} while (false);
$t14 = $l4 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C2210::f2210($l0, ((unpack('V', $__astroCompiler_M, $t14)[1]) + 20) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2210::f2210($l0, ($l1 + 12) & 0xFFFFFFFF);
do {
$t15 = $l1 + 28; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
C2356::f2356($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
