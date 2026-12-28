<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3976 {
public static function f3976($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
$t3 = (($l0 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 1);
if ($t5) { break 1; }
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C716::f716(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], 1115604, 4);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l0 = 1;
$t11 = $l2 + 16; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 4; }
$t13 = $l2 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = C716::f716($l1, $l2, 1117476, 15);
$t17 = $t16;
if ($t17) { break 3; }
$t18 = C716::f716($l1, $l2, 1117491, 15);
$t19 = $t18;
if ($t19) { break 3; }
$t20 = C716::f716($l1, $l2, 1117506, 22);
$t21 = $t20;
if ($t21) { break 3; }
$t22 = C716::f716($l1, $l2, 1117528, 22);
$t23 = $t22;
if ($t23) { break 3; }
$l0 = 0;
$t24 = C716::f716($l1, $l2, 1117550, 24);
$t25 = $t24;
if ($t25) { break 4; }
$t26 = C716::f716($l1, $l2, 1116026, 6);
$s0 = $t26 ^ 1;
return $s0;
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
