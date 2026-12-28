<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C632 {
public static function f632($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C966::f966(((unpack('V', $__astroCompiler_M, $t0)[1]) + 20) & 0xFFFFFFFF);
$t2 = $t1;
if ($t2) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l3 = ($l0 + 12) & 0xFFFFFFFF;
C5931::f5931(($l1 + 24) & 0xFFFFFFFF, $l3);
$t3 = $l1 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l4 === 0);
if ($t5) { break 2; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t6 = $l5; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l2 = ord($__astroCompiler_M[$t6]);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t7 = ($l2 !== 5);
if ($t7) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5931::f5931(($l1 + 16) & 0xFFFFFFFF, $l3);
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = ((unpack('V', $__astroCompiler_M, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l5 === 0);
if ($t10) { break 2; }
do {
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
$t13 = (($l4 + 4) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C7170::f7170(($l1 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = unpack('V', $__astroCompiler_M, $t16)[1];
if ($t17) { break 4; }
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C5931::f5931($l1, ((unpack('V', $__astroCompiler_M, $t18)[1]) + 20) & 0xFFFFFFFF);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = ((unpack('V', $__astroCompiler_M, $t19)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = (int)(($l4 !== 0));
$t21 = ($l4 === 0);
if ($t21) { break 3; }
do {
$t22 = $l5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ord($__astroCompiler_M[$t22]);
if ($t23) { break 1; }
$t24 = (($l5 + 4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = C757::f757(((unpack('V', $__astroCompiler_M, $t24)[1]) + 8) & 0xFFFFFFFF, 1082795, 3);
$t26 = $t25;
if ($t26) { break 4; }
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
