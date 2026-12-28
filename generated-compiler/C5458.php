<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5458 {
public static function f5458($l0, $l1) {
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
C5426::f5426($l0, 100, $l1);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C5426::f5426($l0, 101, $l3);
C5548::f5548($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === 0);
if ($t2) { break 1; }
C5524::f5524($l0, $l4);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = ((unpack('V', $__astroCompiler_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l5 === 0);
if ($t5) { break 2; }
$t6 = $l4 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
do {
$t7 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) !== 1);
if ($t8) { break 1; }
C5426::f5426($l0, 111, $l3);
C5452::f5452($l0, ($l3 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
C5426::f5426($l0, 110, $l3);
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
do {
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 1);
if ($t11) { break 1; }
C5549::f5549($l0, $l6);
break 2;
} while (false);
C5550::f5550($l0, $l6);
} while (false);
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = ord($__astroCompiler_M[$t12]);
$t13 = ($l6 === 255);
if ($t13) { break 1; }
$t14 = $l3 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = unpack('V', $__astroCompiler_M, $t14)[1];
do {
do {
do {
do {
$t15 = $l6;
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 3; } elseif ($t15 === 3) { break 4; } else { break 1; }
} while (false);
C5509::f5509($l0, $l3);
break 4;
} while (false);
C5460::f5460($l0, $l3);
break 3;
} while (false);
C5458::f5458($l0, $l3);
break 2;
} while (false);
C5459::f5459($l0, $l3);
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
C5445::f5445($l0);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5445::f5445($l0);
C5551::f5551($l0, ($l1 + 12) & 0xFFFFFFFF);
do {
$t16 = $l1 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
C5426::f5426($l0, 102, $l3);
C5548::f5548($l0, ($l3 + 8) & 0xFFFFFFFF);
C5445::f5445($l0);
} while (false);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
