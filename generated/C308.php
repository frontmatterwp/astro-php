<?php
namespace AstroPHP\Internal\Generated;
final class C308 {
public static function f308($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
C1729::f1729(($l0 + 12) & 0xFFFFFFFF);
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$l2 = (__mul32($l1, 36)) & 4294967288;
$l1 = ((($l2 + $l1) & 0xFFFFFFFF) + 49) & 0xFFFFFFFF;
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 28; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C84::f84(((((unpack('V', $__astroPHP_M, $t3)[1]) - $l2) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF, $l1, 8);
} while (false);
do {
$t4 = $l0 + 48; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$l2 = (__mul32($l1, 12)) & 4294967288;
$l1 = ((($l2 + $l1) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
$t7 = $l0 + 44; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
C84::f84(((((unpack('V', $__astroPHP_M, $t7)[1]) - $l2) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF, $l1, 8);
} while (false);
do {
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l5 = $l1;
$l6 = ($l4 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t11 = $l6 + 32; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (__s32((unpack('V', $__astroPHP_M, $t11)[1])) < __s32(2147483650));
if ($t12) { break 1; }
$l7 = ($l6 + 32) & 0xFFFFFFFF;
do {
$t13 = $l6 + 40; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$t15 = $l6 + 36; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l8 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l8;
$t16 = $l8;
if ($t16) { continue 1; }
break;
}
} while (false);
C112::f112($l7, 4, 4);
} while (false);
do {
$t17 = $l6 + 80; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) === 0);
if ($t18) { break 1; }
C208::f208(($l6 + 80) & 0xFFFFFFFF);
} while (false);
$l2 = ($l5 + 1) & 0xFFFFFFFF;
$l1 = $l2;
$t19 = ($l2 !== $l3);
if ($t19) { continue 1; }
break;
}
} while (false);
C112::f112($l0, 16, 96);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
