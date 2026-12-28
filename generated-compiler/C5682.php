<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5682 {
public static function f5682($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C11418::f11418($l0);
$l3 = $t0;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
do {
do {
do {
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 < 17);
if ($t4) { break 1; }
$l6 = (($l5 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = $l8;
$t5 = ($l6 === $l1);
if ($t5) { break 2; }
$l0 = ($l4 + $l1) & 0xFFFFFFFF;
$t6 = (($l0 + 8) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l8 = (unpack('P', $__astroCompiler_M, $t6)[1]) ^ -6626703657320631856;
$t7 = $l0; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l7 = (unpack('P', $__astroCompiler_M, $t7)[1]) ^ $l7;
$l8 = (__rotl64((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))), 32)) ^ (__mul64((__shru64($l8, 32)), ($l7 & 4294967295)));
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l7 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C799::f799(($l2 + 16) & 0xFFFFFFFF, ($l5 + 4294967280) & 0xFFFFFFFF, $l4, $l5, 1148664);
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l1 <= 7);
if ($t9) { break 3; }
$t10 = ($l1 <= 15);
if ($t10) { break 4; }
$t11 = $l2 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l8 = (unpack('P', $__astroCompiler_M, $t12)[1]) ^ $l9;
$t13 = $l1; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l7 = (unpack('P', $__astroCompiler_M, $t13)[1]) ^ $l7;
break 2;
} while (false);
do {
do {
do {
$t14 = ($l5 > 7);
if ($t14) { break 1; }
$t15 = ($l5 > 3);
if ($t15) { break 2; }
$t16 = $l5;
if ($t16) { break 3; }
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
break 4;
} while (false);
$t17 = $l4; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l8 = unpack('P', $__astroCompiler_M, $t17)[1];
C799::f799($l2, ($l5 + 4294967288) & 0xFFFFFFFF, $l4, $l5, 1148744);
$t18 = $l2 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) !== 8);
if ($t19) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = (unpack('V', $__astroCompiler_M, $t20)[1]); if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l8 = (unpack('P', $__astroCompiler_M, $t21)[1]) ^ 1376283091369227076;
break 3;
} while (false);
$t22 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
C799::f799(($l2 + 8) & 0xFFFFFFFF, ($l5 + 4294967292) & 0xFFFFFFFF, $l4, $l5, 1148712);
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) !== 4);
if ($t24) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = (unpack('V', $__astroCompiler_M, $t25)[1]); if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = (unpack('V', $__astroCompiler_M, $t26)[1]) ^ 1376283091369227076;
break 2;
} while (false);
$t27 = (((($l4 + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = (($l4 + ($l5 >> (1 & 31))) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l8 = (((ord($__astroCompiler_M[$t27])) << (8 & 63)) | (ord($__astroCompiler_M[$t28]))) ^ 1376283091369227076;
$t29 = $l4; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l7 = (ord($__astroCompiler_M[$t29])) ^ 2611923443488327891;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
$l8 = ((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))) ^ $l5) ^ (__rotl64((__mul64((__shru64($l7, 32)), ($l8 & 4294967295))), 32));
$l1 = ((__mul32((((__mul32((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l8, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF;
$s0 = ((__rotl32($l1, 15)) ^ $l1);
return $s0;
} while (false);
C11770::f11770(0, 8, $l1, 1148680);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(8, 16, $l1, 1148696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1148876, 43, ($l2 + 31) & 0xFFFFFFFF, 1148860, 1148760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1148876, 43, ($l2 + 31) & 0xFFFFFFFF, 1148860, 1148728);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
