<?php
namespace AstroPHP\Internal\Generated;
final class C52 {
public static function f52($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = ($l1 < 2);
if ($t0) { break 1; }
do {
do {
$t1 = $l0 + 32; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 28; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = (($l3 === $l4)) ? ((int)(((unpack('V', $__astroPHP_M, $t1)[1]) < (unpack('V', $__astroPHP_M, $t2)[1])))) : ((int)(($l3 < $l4)));
if ($t5) { break 1; }
$t6 = ($l1 !== 2);
if ($t6) { break 2; }
$l3 = 0;
$l4 = 2;
break 5;
} while (false);
$l3 = 1;
$l4 = 2;
$t7 = ($l1 === 2);
if ($t7) { break 4; }
$l3 = ($l0 + 52) & 0xFFFFFFFF;
$l4 = 2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l3 = $l3;
$t8 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = (($l3 + 4294967276) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = (($l3 + 4294967272) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = (((($l5 === $l6)) ? ((int)(((unpack('V', $__astroPHP_M, $t8)[1]) < (unpack('V', $__astroPHP_M, $t9)[1])))) : ((int)(($l5 < $l6)))) === 1);
if ($t12) { break 1; }
$l3 = 1;
$l4 = $l4;
break 6;
} while (false);
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l5;
$t13 = ($l1 !== $l5);
if ($t13) { continue 1; }
break;
}
$l3 = 1;
break 3;
} while (false);
$l3 = ($l0 + 52) & 0xFFFFFFFF;
$l4 = 2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l3 = $l3;
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = (($l3 + 4294967276) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = (($l3 + 4294967272) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l6 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = (((($l5 === $l6)) ? ((int)(((unpack('V', $__astroPHP_M, $t14)[1]) < (unpack('V', $__astroPHP_M, $t15)[1])))) : ((int)(($l5 < $l6)))) === 0);
if ($t18) { break 1; }
$l3 = 0;
$l4 = $l4;
break 5;
} while (false);
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l5;
$t19 = ($l1 !== $l5);
if ($t19) { continue 1; }
break;
}
} while (false);
$l3 = 0;
} while (false);
$l4 = $l1;
} while (false);
$l3 = $l3;
do {
do {
$t20 = ($l4 !== $l1);
if ($t20) { break 1; }
$t21 = ($l3 === 0);
if ($t21) { break 2; }
$l4 = $l1 >> (1 & 31);
$t22 = ($l4 === 0);
if ($t22) { break 2; }
$l3 = ((((__mul32($l1, 20)) + $l0) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$l1 = $l0;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l3 = $l3;
C1778::f1778($l1, $l3, 5);
$l3 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$t23 = $l5;
if ($t23) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C53::f53($l0, $l1, 0, (((__clz32(($l1 | 1))) << (1 & 31)) & 0xFFFFFFFF) ^ 62, $l2);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
