<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C872 {
public static function f872($l0, $l1) {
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
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 + 4294967286) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 11; } elseif ($t1 === 3) { break 11; } elseif ($t1 === 4) { break 11; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 10; } elseif ($t1 === 7) { break 11; } elseif ($t1 === 8) { break 5; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 6; } elseif ($t1 === 12) { break 11; } elseif ($t1 === 13) { break 11; } elseif ($t1 === 14) { break 7; } else { break 1; }
} while (false);
$t2 = ($l3 === 32);
if ($t2) { break 8; }
break 10;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = ((unpack('V', $__astroCompiler_M, $t4)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l3 === 0);
if ($t6) { break 10; }
do {
do {
do {
do {
$t7 = $l0; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) + 4294967232) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 4; } else { break 1; }
} while (false);
$t9 = C786::f786($l0);
$l4 = $t9;
$t10 = $l4;
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = (($l0 + 4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C872::f872($l4, $l1);
} while (false);
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C874::f874(unpack('V', $__astroCompiler_M, $t12)[1], $l1);
break 8;
} while (false);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C875::f875(unpack('V', $__astroCompiler_M, $t13)[1], $l1);
break 7;
} while (false);
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = unpack('V', $__astroCompiler_M, $t14)[1];
C872::f872(($l0 + 16) & 0xFFFFFFFF, $l1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 3;
} while (false);
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l0 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = ((unpack('V', $__astroCompiler_M, $t16)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l0 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (unpack('V', $__astroCompiler_M, $t17)[1]) + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t18)[1]) + 20) & 0xFFFFFFFF);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C876::f876(unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1], $l1);
break 2;
} while (false);
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l0 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ord($__astroCompiler_M[$t22]);
if ($t23) { break 1; }
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C875::f875(unpack('V', $__astroCompiler_M, $t24)[1], $l1);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
