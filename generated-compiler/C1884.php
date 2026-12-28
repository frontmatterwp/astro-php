<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1884 {
public static function f1884($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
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
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 25; } elseif ($t1 === 1) { break 25; } elseif ($t1 === 2) { break 25; } elseif ($t1 === 3) { break 25; } elseif ($t1 === 4) { break 25; } elseif ($t1 === 5) { break 25; } elseif ($t1 === 6) { break 25; } elseif ($t1 === 7) { break 25; } elseif ($t1 === 8) { break 25; } elseif ($t1 === 9) { break 25; } elseif ($t1 === 10) { break 25; } elseif ($t1 === 11) { break 25; } elseif ($t1 === 12) { break 25; } elseif ($t1 === 13) { break 25; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 3; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 5; } elseif ($t1 === 18) { break 24; } elseif ($t1 === 19) { break 6; } elseif ($t1 === 20) { break 7; } elseif ($t1 === 21) { break 8; } elseif ($t1 === 22) { break 9; } elseif ($t1 === 23) { break 10; } elseif ($t1 === 24) { break 11; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 12; } elseif ($t1 === 27) { break 13; } elseif ($t1 === 28) { break 14; } elseif ($t1 === 29) { break 15; } elseif ($t1 === 30) { break 16; } elseif ($t1 === 31) { break 17; } elseif ($t1 === 32) { break 18; } elseif ($t1 === 33) { break 19; } elseif ($t1 === 34) { break 20; } elseif ($t1 === 35) { break 21; } elseif ($t1 === 36) { break 22; } elseif ($t1 === 37) { break 25; } else { break 25; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF;
continue 21;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
C1884::f1884($l0, ($l1 + 8) & 0xFFFFFFFF);
C1885::f1885($l0, ($l1 + 44) & 0xFFFFFFFF);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 20;
} while (false);
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
C1886::f1886($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C1887::f1887($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l1 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF;
continue 19;
} while (false);
do {
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
C1886::f1886($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 1; }
C1888::f1888($l0, $l3);
} while (false);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C1887::f1887($l0, unpack('V', $__astroCompiler_M, $t14)[1]);
$t15 = $l1 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 8) & 0xFFFFFFFF;
continue 18;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
C1884::f1884($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 17;
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (unpack('V', $__astroCompiler_M, $t17)[1]) + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1889::f1889($l0, unpack('V', $__astroCompiler_M, $t18)[1]);
break 18;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C1890::f1890($l0, ((unpack('V', $__astroCompiler_M, $t19)[1]) + 8) & 0xFFFFFFFF);
break 17;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C1891::f1891($l0, ((unpack('V', $__astroCompiler_M, $t20)[1]) + 8) & 0xFFFFFFFF);
break 16;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C1885::f1885($l0, ((unpack('V', $__astroCompiler_M, $t21)[1]) + 64) & 0xFFFFFFFF);
break 15;
} while (false);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C1892::f1892($l0, ((unpack('V', $__astroCompiler_M, $t22)[1]) + 32) & 0xFFFFFFFF);
break 14;
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
C5931::f5931($l2, ($l1 + 8) & 0xFFFFFFFF);
C1890::f1890($l0, ($l1 + 24) & 0xFFFFFFFF);
break 13;
} while (false);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t24)[1]) + 8) & 0xFFFFFFFF);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = ((unpack('V', $__astroCompiler_M, $t25)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t27 = ($l1 === 0);
if ($t27) { break 13; }
C1892::f1892($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C1893::f1893($l0, ((unpack('V', $__astroCompiler_M, $t28)[1]) + 8) & 0xFFFFFFFF);
break 11;
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + 8) & 0xFFFFFFFF;
continue 8;
} while (false);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = (unpack('V', $__astroCompiler_M, $t30)[1]) + 24; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l1 === 0);
if ($t32) { break 9; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 7;
} while (false);
do {
do {
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l1 + 8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) !== 3);
if ($t35) { break 1; }
$t36 = $l1 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C1894::f1894($l0, unpack('V', $__astroCompiler_M, $t36)[1]);
break 2;
} while (false);
$t37 = C1862::f1862(($l1 + 8) & 0xFFFFFFFF);
C333::f333($t37);
} while (false);
$t38 = $l1 + 16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l1 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l1 === 0);
if ($t39) { break 8; }
C1890::f1890($l0, ($l1 + 8) & 0xFFFFFFFF);
break 8;
} while (false);
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
C333::f333(($l1 + 8) & 0xFFFFFFFF);
$t41 = $l1 + 16; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = ($l1 === 0);
if ($t42) { break 7; }
C1890::f1890($l0, ($l1 + 8) & 0xFFFFFFFF);
break 7;
} while (false);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C1890::f1890($l0, ((unpack('V', $__astroCompiler_M, $t43)[1]) + 8) & 0xFFFFFFFF);
break 6;
} while (false);
$t44 = $l1 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l1 = ((unpack('V', $__astroCompiler_M, $t44)[1]) + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l1 = ((unpack('V', $__astroCompiler_M, $t45)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = ((unpack('V', $__astroCompiler_M, $t46)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C1894::f1894($l0, unpack('V', $__astroCompiler_M, $t47)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
