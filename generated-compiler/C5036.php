<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5036 {
public static function f5036($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 23; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
do {
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l0 === 0);
if ($t3) { break 1; }
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
$t7 = $l3 + 24; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 28; $t10 = ($l3 + 23) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
do {
do {
$l4 = ($l4 + 4294967281) & 0xFFFFFFFF;
$t11 = ($l4 > 18);
if ($t11) { break 1; }
$t12 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 262183;
if ($t12) { break 2; }
} while (false);
C4804::f4804(($l3 + 24) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 40);
C4804::f4804(($l3 + 24) & 0xFFFFFFFF, $l1);
C4747::f4747($l4, 41);
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = ($l1 + 160) & 0xFFFFFFFF;
$l0 = ((($l0 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = ($l0 === 0);
if ($t13) { break 2; }
C4748::f4748($l1);
C4747::f4747($l4, 38);
C4748::f4748($l1);
$t14 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l5 = ord($__astroCompiler_M[$t14]);
$t15 = $l3 + 24; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 28; $t18 = ($l3 + 23) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
do {
do {
do {
$l5 = ($l5 + 4294967281) & 0xFFFFFFFF;
$t19 = ($l5 > 18);
if ($t19) { break 1; }
$t20 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 262183;
if ($t20) { break 2; }
} while (false);
C4804::f4804(($l3 + 24) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
C4747::f4747($l4, 40);
C4804::f4804(($l3 + 24) & 0xFFFFFFFF, $l1);
C4747::f4747($l4, 41);
} while (false);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
