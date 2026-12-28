<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2414 {
public static function f2414($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = 2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 9; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 11; } elseif ($t1 === 8) { break 11; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 9; } elseif ($t1 === 11) { break 9; } elseif ($t1 === 12) { break 11; } elseif ($t1 === 13) { break 11; } elseif ($t1 === 14) { break 11; } elseif ($t1 === 15) { break 11; } elseif ($t1 === 16) { break 11; } elseif ($t1 === 17) { break 9; } elseif ($t1 === 18) { break 11; } elseif ($t1 === 19) { break 9; } elseif ($t1 === 20) { break 11; } elseif ($t1 === 21) { break 11; } elseif ($t1 === 22) { break 9; } elseif ($t1 === 23) { break 9; } elseif ($t1 === 24) { break 11; } elseif ($t1 === 25) { break 7; } else { break 11; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 12; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l3 = ord($__astroCompiler_M[$t3]);
break 10;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]) + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('e', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 == $l4);
if ($t6) { break 8; }
} while (false);
$l3 = 0;
break 8;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C6150::f6150(unpack('V', $__astroCompiler_M, $t7)[1]);
$l3 = $t8 ^ 1;
break 7;
} while (false);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]) + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = (int)(((unpack('V', $__astroCompiler_M, $t10)[1]) !== 0));
break 6;
} while (false);
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5931::f5931($l2, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 0);
if ($t13) { break 5; }
$t14 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l0 === 0);
if ($t15) { break 5; }
$t16 = $l0 + 28; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) !== 1);
if ($t17) { break 5; }
$t18 = $l0 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 0);
if ($t19) { break 5; }
$t20 = $l0 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = (int)(((unpack('V', $__astroCompiler_M, $t20)[1]) !== 0));
break 5;
} while (false);
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t21)[1]) + 8) & 0xFFFFFFFF);
$t22 = $l2 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l0 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l0 === 0);
if ($t23) { break 4; }
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l0 = ((((unpack('V', $__astroCompiler_M, $t24)[1]) + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$t25 = $l0;
if ($t25) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1;
break 2;
} while (false);
$l3 = (int)(($l4 != (0.0)));
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
