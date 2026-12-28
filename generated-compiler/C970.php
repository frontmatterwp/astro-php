<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C970 {
public static function f970($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = 24;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 10; } elseif ($t1 === 2) { break 10; } elseif ($t1 === 3) { break 10; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 10; } elseif ($t1 === 6) { break 10; } elseif ($t1 === 7) { break 11; } elseif ($t1 === 8) { break 11; } elseif ($t1 === 9) { break 2; } elseif ($t1 === 10) { break 3; } elseif ($t1 === 11) { break 2; } elseif ($t1 === 12) { break 7; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 10; } elseif ($t1 === 15) { break 9; } elseif ($t1 === 16) { break 5; } else { break 10; }
} while (false);
$l3 = 8;
break 10;
} while (false);
$l3 = 32;
break 9;
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
C970::f970(($l3 + 16) & 0xFFFFFFFF, $l1);
$l0 = ($l3 + 24) & 0xFFFFFFFF;
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 255);
if ($t4) { continue 9; }
break 7;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 16) & 0xFFFFFFFF);
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = ($l4 + (__mul32((unpack('V', $__astroCompiler_M, $t7)[1]), 36))) & 0xFFFFFFFF;
break 4;
} while (false);
$l3 = 16;
break 6;
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF);
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = ((unpack('V', $__astroCompiler_M, $t9)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t10 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l0 === 0);
if ($t11) { break 5; }
C970::f970($l3, $l1);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l0 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 255);
if ($t14) { break 3; }
C872::f872(($l0 + 8) & 0xFFFFFFFF, $l1);
break 3;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = ($l4 === $l5);
if ($t15) { break 3; }
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = ((unpack('V', $__astroCompiler_M, $t16)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = ($l0 === 0);
if ($t18) { break 2; }
C970::f970($l3, $l1);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l4 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C5931::f5931(($l2 + 40) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t20)[1]) + 8) & 0xFFFFFFFF);
$t21 = $l2 + 44; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l0 = ((unpack('V', $__astroCompiler_M, $t21)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t22 = $l2 + 40; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t23 = ($l0 === 0);
if ($t23) { break 2; }
C970::f970($l3, $l1);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t24 = $l4 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l0 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l0 === 0);
if ($t25) { break 1; }
$t26 = $l0 + 32; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t26)[1]) + 8) & 0xFFFFFFFF);
$t27 = $l2 + 36; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l0 = ((unpack('V', $__astroCompiler_M, $t27)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t28 = $l2 + 32; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t29 = ($l0 === 0);
if ($t29) { break 2; }
C970::f970($l3, $l1);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = $l4 + 16; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l0 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l0 === 0);
if ($t31) { break 1; }
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t32 = $l2 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l0 = ((unpack('V', $__astroCompiler_M, $t32)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t33 = $l2 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l3 = unpack('V', $__astroCompiler_M, $t33)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t34 = ($l0 === 0);
if ($t34) { break 2; }
C970::f970($l3, $l1);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t35 = $l0 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l0 = ((unpack('V', $__astroCompiler_M, $t35)[1]) + $l3) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
