<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1006 {
public static function f1006($l0, $l1) {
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
$l3 = ($l1 + 20) & 0xFFFFFFFF;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l3);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
do {
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 1; }
$t5 = (($l5 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C757::f757(((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF, 1083420, 11);
$t7 = $t6;
if ($t7) { break 4; }
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l1 + 12) & 0xFFFFFFFF;
do {
do {
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ord($__astroCompiler_M[$t8]);
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 3; } elseif ($t9 === 3) { break 1; } elseif ($t9 === 4) { break 3; } else { break 3; }
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$l5 = ($l4 + 12) & 0xFFFFFFFF;
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { continue 1; } elseif ($t12 === 2) { break 3; } else { break 2; }
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C498::f498($l0, unpack('V', $__astroCompiler_M, $t13)[1]);
} while (false);
C5931::f5931($l2, $l3);
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = ((unpack('V', $__astroCompiler_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l4 === 0);
if ($t16) { break 2; }
$t17 = $l5 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
do {
$t18 = $l5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) !== 1);
if ($t19) { break 1; }
C342::f342($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t20 = $l1 + 16; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l3 = ord($__astroCompiler_M[$t20]);
$t21 = ($l3 === 255);
if ($t21) { break 1; }
do {
do {
do {
$t22 = $l3;
if ($t22 === 0) { break 4; } elseif ($t22 === 1) { break 1; } elseif ($t22 === 2) { break 2; } elseif ($t22 === 3) { break 3; } else { break 4; }
} while (false);
$t23 = $l1 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C437::f437($l0, ((unpack('V', $__astroCompiler_M, $t23)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t24 = $l1 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C435::f435($l0, unpack('V', $__astroCompiler_M, $t24)[1]);
break 2;
} while (false);
$t25 = $l1 + 20; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C436::f436($l0, ((unpack('V', $__astroCompiler_M, $t25)[1]) + 20) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
