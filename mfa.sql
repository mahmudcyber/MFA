-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2025 at 11:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mfa`
--

-- --------------------------------------------------------

--
-- Table structure for table `sec_answer`
--

CREATE TABLE `sec_answer` (
  `id` int(11) NOT NULL,
  `sec_quest` int(11) NOT NULL,
  `answer` varchar(250) NOT NULL,
  `user` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sec_answer`
--

INSERT INTO `sec_answer` (`id`, `sec_quest`, `answer`, `user`) VALUES
(30, 1, '$2y$10$gP7.sInvif2TEqHEGoxDcOHqXEFedMAaSs4X3/mH1B0zoeULF5jlC', '18/12345A/1'),
(31, 2, '$2y$10$fxZS1Ij1uhC00vAf6v.AQOJNXuXoyQSXmJ68J2d6Y.eyQ3gf3fMe.', '18/12345A/1'),
(32, 3, '$2y$10$0ymngpvx/92DuLWGaUrfDu86TEIqdWfREoA7aUABJt6l7jxbKgVpe', '18/12345A/1'),
(0, 1, '$2y$10$.VvK1VUMxcZLmEjEJ.iHX.5Yy9KK0XuF3Q.7BjF01tnHzVnOpbavW', 'IDEAS/24/77289'),
(0, 2, '$2y$10$tiClN/a0.pPg8wHRbyQqrOQc6lE6h0/Twp6nyg9O8jHAu.ofazR52', 'IDEAS/24/77289'),
(0, 3, '$2y$10$RE9q1cr/PKZ9TUIo6Sk6L.hbh4/IjLj9T23tmJATBSEsx2FQrFWkK', 'IDEAS/24/77289'),
(0, 1, '$2y$10$q6uoi2ropJLcImJhATJ/UO/v7lJ4hDlkODWsoiV5LtR5.I1xTpBUq', 'IDEAS/24/77289'),
(0, 2, '$2y$10$KM8Un.5HGpOaPM1xdrrjquuCVYF1jKm/oSNZTKgaHGBJcOq.opMx6', 'IDEAS/24/77289'),
(0, 3, '$2y$10$XvRrGb20TJJ3B704EBfJxeq5zKIu9Oh9TPYcArLyP9nXZXuZzctj6', 'IDEAS/24/77289'),
(0, 1, '$2y$10$fii.A721KoS6jwFaUl73qOQwpuLuOKlbJEUCq185wjsIbDJEeVygy', 'IDEAS/24/77289'),
(0, 2, '$2y$10$yv4ve3VVDKvWfZFJTFeiveGEBj7YgfTnFPjMVU9oV1rVdFiUSRoFC', 'IDEAS/24/77289'),
(0, 3, '$2y$10$GamLP0.Dyy.lJWndLkdLyODJhxBUxighUt4ODkYkeMb4AjxW5s0nm', 'IDEAS/24/77289'),
(0, 1, '$2y$10$FNXWYSIxY3cnqfs.I07zp.iWU7gNAHQ0iXSJ0nVu3p/lA/tO4vLla', 'IDEAS/24/77289'),
(0, 2, '$2y$10$87nFAF5vzwW5ZefxFMQoa.WH8iOpvd2ognELYZYA6InW6AakLOi/a', 'IDEAS/24/77289'),
(0, 3, '$2y$10$B775hcwRhKlPbop532HGK.8KxJMX8/MS1t7uq8IkMrvRTgiAoYTW6', 'IDEAS/24/77289'),
(0, 1, '$2y$10$pXfInavRw6ZCCY0qUXw6Pu2Uzp1hcPEiCpKYISDkkmkHzwgzGCTcK', 'IDEAS/24/77289'),
(0, 2, '$2y$10$3l5NyN6RBOm0sn43mOGb8O9VvFmmihEa5gQVyklg8pKI/OhzLADsG', 'IDEAS/24/77289'),
(0, 3, '$2y$10$HNhrK7dQLvL7/5ki7.ZQU.HWgSf9FQjLouvSlkOevAF0jxkjAiXBS', 'IDEAS/24/77289'),
(0, 1, '$2y$10$F5DHFOtsRwJGihH427mTlej87g3ln/VGc2YmT12RyqSOXekL3Rz62', 'IDEAS/24/77289'),
(0, 2, '$2y$10$L5pXOEIrqH/FDslmCHHlt.e.vYLBl.uQUB1nMEopd2JfmNELGDDX6', 'IDEAS/24/77289'),
(0, 3, '$2y$10$.jDP7hamlMk6KJJo7OoIQuORucpH.GvGochC93wXl0OYayGm8DVLW', 'IDEAS/24/77289'),
(0, 1, '$2y$10$IDdwudtVTfu1.0WdBJjg3ufhpgHI2qlBWS3JjZX1rTDwaB3aJrrwu', 'IDEAS/24/77289'),
(0, 2, '$2y$10$U5R7p9xoel6EqAIM9QLb8e5hF5AtP58pLAURiBvhWbZMbwQ2o3IIe', 'IDEAS/24/77289'),
(0, 3, '$2y$10$yz7w0dKHpAdS0xEvv91R4OX2sAjcFroTRoBD26b/6P5nBVFtyVTtm', 'IDEAS/24/77289'),
(0, 1, '$2y$10$cIJZLSmTV5ecptcPv6jV9.w1Fsx602PQurvqqp/61JzmO8xPokW22', 'IDEAS/24/77289'),
(0, 2, '$2y$10$K5LQ6fXNrYPgdaKwByFWj.nyIb4XvJr.xVp8GGSOYjjMlKok8ajGe', 'IDEAS/24/77289'),
(0, 3, '$2y$10$RawsfOg6qEiahKvxMyswbOYbzmuW3q4hb0t9zr94cNu/hi7bNdcs.', 'IDEAS/24/77289'),
(0, 1, '$2y$10$AsasXCd6zia2hA3MdXG5EeW1pENb8E5SLzx1uudVuUiDGO13VM/0O', 'IDEAS/24/77289'),
(0, 2, '$2y$10$pXHEnt9guuMwmt5rbjg5VeRqCJQDDh8P8kggVxrijbLJ3PfNTPecW', 'IDEAS/24/77289'),
(0, 3, '$2y$10$jiYKbj2SO9Gh.xeumzFYw.SXFEzu4lzWPwm4wu6iEAfhxf75OX002', 'IDEAS/24/77289'),
(0, 1, '$2y$10$ZwgE.i7KipNOnlnSkW6dXuOH1MoUwqw5WbXsRzGoy.A0ZxorK4MjO', 'IDEAS/24/77289'),
(0, 2, '$2y$10$/qjD4mxoChDqcVC57s87iO59thxbpENP81KWsF7oZyn4uz8hOAZGW', 'IDEAS/24/77289'),
(0, 3, '$2y$10$MFrnXd9H.DQxpfniPAJw6.8F5KyOnKJMlxXja.hI96OR2qwQpTa82', 'IDEAS/24/77289'),
(0, 1, '$2y$10$/SqyOcVHNuKVWdQOZbuhee8AGXLiH4Pht6rXcow7ehllydsQ8yObW', 'IDEAS/24/77289'),
(0, 2, '$2y$10$22SQiEfrh2HVJjfKEPIbF.L4PtoTM4ekIroMTl3VMdgbtkP.IFmrG', 'IDEAS/24/77289'),
(0, 3, '$2y$10$1W.NR3jvtq66RRGCttACyu63fM5bam2ALhuzw.Sycrt6Ny2nNU/ye', 'IDEAS/24/77289'),
(0, 1, '$2y$10$nYbYY1ZxQE2tM7O/e5XiROaNtP3dXjY0dhtJ3f47urucoYvfntpsm', 'IDEAS/24/77289'),
(0, 2, '$2y$10$80STydmyjvFJqcEi26bQNeP.FdJQDeEtKxo1qwFMchslcjAAlHUnO', 'IDEAS/24/77289'),
(0, 3, '$2y$10$Za5ioaJW1AC5vxo6DrlprOTlt8HHR184I9MKxlxHX/4SvVUliAMc.', 'IDEAS/24/77289'),
(0, 1, '$2y$10$grNZHG7Z5NJBf0sWJkdmVu3R8v3rdhGPmD6v/kqsWwBd.j40ERBrq', 'IDEAS/24/77289'),
(0, 2, '$2y$10$OFNpsxRazlQ.tSGV39aVJ.NFVbnwfIEAzYbLto7AT5bUdJzRUR5EC', 'IDEAS/24/77289'),
(0, 3, '$2y$10$u8aATUIZ7thPzK9LI3G.7esFqQPjFZell9KUyG9GkAHz0FlSbO/7e', 'IDEAS/24/77289'),
(0, 1, '$2y$10$5UcKvXe5aumVAuY0GnQXxOaHYOcdgoFjdv.8Wcjx1SfAOjWrTdKvu', 'IDEAS/24/77289'),
(0, 2, '$2y$10$/l46I4AXkNp8.c/vgFU8e.AQZp5x68I0cxNspS4dlgUzaN5aB.iR6', 'IDEAS/24/77289'),
(0, 3, '$2y$10$.crfptFI0kdiVC0QlaKwD.ptSSnP3yERzmTLJhjO3P917valyW3MO', 'IDEAS/24/77289'),
(0, 1, '$2y$10$jHnhDr6E2L/WN/Qkam4TrO2kionahFbgshULL3QCeZ5fASypnDF6e', 'IDEAS/24/77289'),
(0, 2, '$2y$10$/Ixr6.8t/5TLAkHeEySqmenJCBQZ7AQiaVbw2i18gyn3.GSfY50gO', 'IDEAS/24/77289'),
(0, 3, '$2y$10$n51xOteosOcdS0pijbbm9OIMJV.Zdl4gRRn81DsC/FFflLLSe7uea', 'IDEAS/24/77289'),
(0, 1, '$2y$10$s3FeZ.wHuq4dit.k3PqJveCFKCQtU2pBCmlfmJPe4W4CDMsN9w/Zu', 'IDEAS/24/77289'),
(0, 2, '$2y$10$vkGPOX7o1p96ZrnpWmrdzuR7/sJl/b.M76CgMG9oaoLGoNO5cYAHq', 'IDEAS/24/77289'),
(0, 3, '$2y$10$vL1VGBlOlL73.99lI4hVXOL.ZR3RQVP7x01675VWCMaxTWXLu95ki', 'IDEAS/24/77289'),
(0, 1, '$2y$10$yw3b2QbiGXKlTFh4UeIr6OlOxtfv5urcNpb0/nCIs6ILoR2M8LTY6', 'IDEAS/24/77289'),
(0, 2, '$2y$10$Q9dFeJWIqBG4xbeMUX878Oo6GcI7AO.JqUh0vFa/0w3YnhT82rMNO', 'IDEAS/24/77289'),
(0, 3, '$2y$10$vEK6CnnJRWZedOVyRU83nurIOfA8jzF/87uhqTtA0XYE8dNMXp5AC', 'IDEAS/24/77289'),
(0, 1, '$2y$10$sDZlYJ45NqggteTibxMKB.Qx4N0jtQuzrgXGOhc2OWXNhXw5WA4Su', 'IDEAS/24/77289'),
(0, 2, '$2y$10$h9gqGPlie4puLwcVsUgo8eUwId5MbK3Wss4949uI/F/1eX1ovxOOO', 'IDEAS/24/77289'),
(0, 3, '$2y$10$oBnL8AWLlJvdH87TKxeBb.3bsLvhAeuzQXfzyxcwUHXB9M6UxaMUG', 'IDEAS/24/77289'),
(0, 1, '$2y$10$Xld1FgQ1eK0whtqPWqkGdO126qzDTrmW8EOpl//QT0RI1GlWRVB9q', 'IDEAS/24/77289'),
(0, 2, '$2y$10$PyapCm635hs4PCPi0wl4JeaOc.JduTIbOps0polM4bX4qBFDYhTU.', 'IDEAS/24/77289'),
(0, 3, '$2y$10$QPblcA6LbygdurYwfBIW2ek9poLquqxr0Oy6CcVT/sJxDA/HjNoiS', 'IDEAS/24/77289'),
(0, 1, '$2y$10$OEQaVu68iEKbV4xfqQBNeeyw4cOZnWzQ9zFUWEIqiYweSZBwCoFu.', 'IDEAS/24/77289'),
(0, 2, '$2y$10$5orogYj7VCvSRlnu4wPA/OVjs5LvzTUR/yYPSsLT./pfpzZ9JbpTC', 'IDEAS/24/77289'),
(0, 3, '$2y$10$VllwSFgKkJ0ZhmxQ8h3Mj.ca.I/JEnL.HWIniNJhZvXGoS2RCs6Be', 'IDEAS/24/77289'),
(0, 1, '$2y$10$5a6rCvZTaVmOtnL0x8MWz.WPTQGUArVL9P1xu5g0pIRih1vr1iuZS', 'IDEAS/24/77289'),
(0, 2, '$2y$10$3rc7QjNC5jpMxYYtREPaF.oFRBqq//0O9riEBxw9ThAdNchQB96Hq', 'IDEAS/24/77289'),
(0, 3, '$2y$10$ghZcPK6VlphLt0.6R6Rhse2QooZehDIuRLap8YdYyiNiR9O6PfuJG', 'IDEAS/24/77289'),
(0, 1, '$2y$10$zTQgjCPLrzUlkTAhVzxxNujBNYzt9iM4Ow5CCx2QsTZxcjZOl9nq.', 'IDEAS/24/77289'),
(0, 2, '$2y$10$WwgFRulZVMbQMAkt6R73cuyxUrAMqPhSt3U6dLfvudmTTfTnDQASW', 'IDEAS/24/77289'),
(0, 3, '$2y$10$h3SiEwS0q61CirIWIM13RuGkB/3iOgAI4T5l//QqhypPJOoNcjEWq', 'IDEAS/24/77289'),
(0, 1, '$2y$10$58RoohbncSueUiu/dgZC.O1M3goAh70gL6uU5nIoY2uNIabh7FG7u', 'IDEAS/24/77289'),
(0, 2, '$2y$10$ow9.IaQ/ze3t4MCTfntpQuDuQQBbc4/148cU7bdG100VBqk7RX0YC', 'IDEAS/24/77289'),
(0, 3, '$2y$10$O0b5fAYciNwerR/St6GqpeJ9Ovl0jUgTQQk1s52UELbdZNn0rk9L2', 'IDEAS/24/77289'),
(0, 1, '$2y$10$ewJgDOFBhcz3/kau5tE3g.xGDnmqoDKes5cgnsZoxW1L3Rmca1LPy', 'IDEAS/24/77289'),
(0, 2, '$2y$10$CB0aT4e0AVM/Z.PcgwN8yeM0yZvfgIto4CF.ggt4860kjmMrgSG3q', 'IDEAS/24/77289'),
(0, 3, '$2y$10$76JcacWtK6.GBn3qd4bQauaec7d7X/dQCToIW4geRfzq9mK6.g6cS', 'IDEAS/24/77289'),
(0, 1, '$2y$10$6YQ5LsbsFsnucjRctzeutO.NdXlwF5RWudbjsTZm4uH5UpGwJTNY2', 'IDEAS/24/77289'),
(0, 2, '$2y$10$xI09Y5mJeNoovyP6C8df1eondbcyqS/rCXuGqo0h/g2JyqSEfQbIW', 'IDEAS/24/77289'),
(0, 3, '$2y$10$H8kJyp7wMlt2jH6JNKxfce/.ZRIuG4sUnITrOBOu5GOpvJorPK8km', 'IDEAS/24/77289'),
(0, 1, '$2y$10$A9T.wTmSodAll7/HNLTGzOaujCnLUR6gDWsQFtEhPItBRcIBJsQt.', 'IDEAS/24/77289'),
(0, 2, '$2y$10$b3wM2HEnJGFdMtdO0wt1sutOXAICbesP1XGtrp..kibp19ylgEA5q', 'IDEAS/24/77289'),
(0, 3, '$2y$10$oCQ.Cqoc1czjLQmwoPcWCeZdcKvxW4LiOD3ouT0f4mVtfiI6f/d2q', 'IDEAS/24/77289'),
(0, 1, '$2y$10$ZUTj0qBrJI5kMbC0EMcutOcQKOsgZxzGTF5UIcgUKShXGljDEwwiC', 'IDEAS/24/77289'),
(0, 2, '$2y$10$RAYkgfGuQXRKcm86yzcT0eeQsyg..sBgpBF8nwFg2aPB7leJ3c2tW', 'IDEAS/24/77289'),
(0, 3, '$2y$10$7CYdRRf8Q0KSX3.HAdUfE.I6XbgGWxu/ulR2vByD3EAI2YhW2EZVW', 'IDEAS/24/77289'),
(0, 1, '$2y$10$z2Y2l/hId0QMKH6HP2pJ9epZQR8iDx.AKmCkpAx4wxHP5Q.N.Qm1G', 'IDEAS/24/77289'),
(0, 2, '$2y$10$b6QaPhdqLAXQxqqMvAxN6uaXBFbv16LxZpZIBX0r1HExMXi.Mtkui', 'IDEAS/24/77289'),
(0, 3, '$2y$10$LCwNWFeyVyoNzg8AI46/b.Vr31TgpnbiGuKa32XV6OfVNzVXoSbei', 'IDEAS/24/77289'),
(0, 1, '$2y$10$0I2pNhdJMxhqZwagu8h8Henw5t63QmqtJAGjtyYsViWCnPgHP.UM.', 'IDEAS/24/77289'),
(0, 2, '$2y$10$2xnsaEmPXO/ENNF0XBYCJehkHyfZCCQ2bwtnvgFaHx3foiFSY3KCi', 'IDEAS/24/77289'),
(0, 3, '$2y$10$7Fd.a7EW6Rb7bG.D19rfW.HnGw2NFQZK4uOibnajB2YVhYl8sZRu.', 'IDEAS/24/77289'),
(0, 1, '$2y$10$KLCUKuJDku0CTeJL0Z/9BeehRA6vJljbYbyj9Mlvs7J46199bCKFS', 'IDEAS/24/77289'),
(0, 2, '$2y$10$NCQr9nWC8UruXJ8D5UJa3ewXdRJ8AzrKxxjAr2q..njvpIqhj7WTu', 'IDEAS/24/77289'),
(0, 3, '$2y$10$9ABJqHEOtmhjjHA6a3DgH.ILfRGTV4VVj5I.2VGiN56bkSquCB4j6', 'IDEAS/24/77289'),
(0, 1, '$2y$10$huTT6HkrRB65V53Q0mN6LeEmlElQQHrTV5NSdOsXvM3.Yb5kmI6J6', 'IDEAS/24/77289'),
(0, 2, '$2y$10$OkLOUOVzO6dniNPRrwy.0.uvSEd5jLHYNEvA00oPCigoHnDN1Jylm', 'IDEAS/24/77289'),
(0, 3, '$2y$10$WyL2wj3UOgN.INTVzP4x/e9FWusXMV4kxrq0uMYsw/.0MRIgaIDYK', 'IDEAS/24/77289'),
(0, 1, '$2y$10$t1RzXRHApAMhBrzB9Ahj0erIHnGoTLdTtjif5e0tVC0sZXnOQbEDe', 'IDEAS/24/77289'),
(0, 2, '$2y$10$qADb4NW9Z827Vkgpggzt.O.tdW6ZkOKPYBB8T.jS47pLL12aBREVa', 'IDEAS/24/77289'),
(0, 3, '$2y$10$cQdDLbvOo4tIlgwk58VBDOPSYI1Mhfj724ZRIVyR5QpgAYPkg5DYi', 'IDEAS/24/77289');

-- --------------------------------------------------------

--
-- Table structure for table `sec_grppass`
--

CREATE TABLE `sec_grppass` (
  `id` int(11) NOT NULL,
  `grppat` varchar(100) NOT NULL,
  `user` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sec_grppass`
--

INSERT INTO `sec_grppass` (`id`, `grppat`, `user`) VALUES
(9, '$2y$10$9CkRKBglZHwa/uK1kD8gaORvZU/5yTPIu9CCYtciYvm1UnagmNfGy', '18/12345A/1'),
(0, '$2y$10$/lMjvmRQBjdkqsY/NcPiR.J7HZzwW2Wi5esliFRc13pcdFrGdru0u', 'IDEAS/24/77289');

-- --------------------------------------------------------

--
-- Table structure for table `sec_question`
--

CREATE TABLE `sec_question` (
  `id` int(11) NOT NULL,
  `quest` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sec_question`
--

INSERT INTO `sec_question` (`id`, `quest`) VALUES
(1, 'What was the name of your first school?'),
(2, 'What is the name of the street you grew up on?'),
(3, 'What is your pet name?');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(100) NOT NULL,
  `level` varchar(50) NOT NULL,
  `regdate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `name`, `gender`, `email`, `contact`, `level`, `regdate`) VALUES
('IDEAS/24/77289', 'SALISU Gambo', 'male', 'salisu.gambo@ideas.com', '09077777778', '200', '2025-02-27');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `s_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `s_status`) VALUES
(29, 'IDEAS/24/77289', 'fd1fea4477c3de8b51e89ed68a6c1d35', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
