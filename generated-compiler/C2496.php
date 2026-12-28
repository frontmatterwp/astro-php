<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2496 {
public static function f2496($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = 7;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l4;
if ($t1 === 0) { break 14; } elseif ($t1 === 1) { break 11; } elseif ($t1 === 2) { break 11; } elseif ($t1 === 3) { break 11; } elseif ($t1 === 4) { break 12; } elseif ($t1 === 5) { break 13; } elseif ($t1 === 6) { break 13; } elseif ($t1 === 7) { break 16; } elseif ($t1 === 8) { break 15; } elseif ($t1 === 9) { break 16; } elseif ($t1 === 10) { break 12; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 1; } elseif ($t1 === 13) { break 16; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 16; } elseif ($t1 === 16) { break 16; } elseif ($t1 === 17) { break 12; } elseif ($t1 === 18) { break 3; } elseif ($t1 === 19) { break 12; } elseif ($t1 === 20) { break 16; } elseif ($t1 === 21) { break 4; } elseif ($t1 === 22) { break 5; } elseif ($t1 === 23) { break 12; } elseif ($t1 === 24) { break 6; } elseif ($t1 === 25) { break 7; } elseif ($t1 === 26) { break 16; } elseif ($t1 === 27) { break 16; } elseif ($t1 === 28) { break 9; } elseif ($t1 === 29) { break 16; } elseif ($t1 === 30) { break 16; } elseif ($t1 === 31) { break 14; } elseif ($t1 === 32) { break 16; } elseif ($t1 === 33) { break 16; } elseif ($t1 === 34) { break 16; } elseif ($t1 === 35) { break 16; } elseif ($t1 === 36) { break 16; } elseif ($t1 === 37) { break 16; } elseif ($t1 === 38) { break 16; } elseif ($t1 === 39) { break 16; } elseif ($t1 === 40) { break 16; } elseif ($t1 === 41) { break 16; } elseif ($t1 === 42) { break 16; } elseif ($t1 === 43) { break 16; } elseif ($t1 === 44) { break 16; } elseif ($t1 === 45) { break 16; } elseif ($t1 === 46) { break 16; } elseif ($t1 === 47) { break 16; } elseif ($t1 === 48) { break 16; } elseif ($t1 === 49) { break 10; } else { break 16; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C2503::f2503(unpack('V', $__astroCompiler_M, $t2)[1], $l1);
$l3 = $t3 & 255;
break 15;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C2453::f2453(unpack('V', $__astroCompiler_M, $t4)[1], $l1);
$l3 = $t5 & 255;
break 14;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C2504::f2504(unpack('V', $__astroCompiler_M, $t6)[1], $l1);
$l3 = $t7 & 255;
break 13;
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C2505::f2505(unpack('V', $__astroCompiler_M, $t8)[1], $l1);
$l3 = $t9 & 255;
break 12;
} while (false);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C6184::f6184(((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
break 11;
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l0 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t13)[1]) + 8) & 0xFFFFFFFF);
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l0 === 0);
if ($t15) { break 9; }
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = ((((unpack('V', $__astroCompiler_M, $t16)[1]) + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$t17 = $l0;
if ($t17) { continue 1; }
break 9;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l0 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C2495::f2495(unpack('V', $__astroCompiler_M, $t18)[1], $l1);
$l3 = $t19 & 255;
break 7;
} while (false);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = C2510::f2510(unpack('V', $__astroCompiler_M, $t20)[1], $l0);
break 6;
} while (false);
$l3 = $l4;
break 5;
} while (false);
$l3 = 6;
break 4;
} while (false);
$l3 = 4;
break 3;
} while (false);
$l3 = 5;
break 2;
} while (false);
$t22 = $l0 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l0 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = C716::f716(unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1], 1096114, 6);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$t27 = $l0 + 40; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 44; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = C716::f716(unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1], 1096120, 4);
$l3 = ($t29) ? 6 : 7;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
